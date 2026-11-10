# On the owner's PC: copy every backup on the droplet that is not here yet, and delete copies
# here older than 90 days. The scheduled task "Pick55 backup pull" runs the copy at
# C:\Users\utexa\pick55-backups\backup-pull.ps1 every day; see docs/backups.md. By hand:
#
#   powershell -NoProfile -ExecutionPolicy Bypass -File C:\Users\utexa\pick55-backups\backup-pull.ps1
#
# It logs in as root, the owner's login: the dumps hold er_users, which only root may read
# (the pick55 alias logs in as claude). BatchMode makes a missing key or a passphrase prompt
# fail at once instead of waiting. A failure is written to pull.log, shown in a message box,
# and returned as exit code 1, which Task Scheduler shows as the task's last result. The
# parameters are for test runs.
param(
	[string]$Remote = 'root@137.184.150.9',
	[string]$RemoteDir = '/var/backups/pick55',
	[string]$Local = 'C:\Users\utexa\pick55-backups',
	[int]$KeepDays = 90,
	[switch]$NoPopup
)
$ErrorActionPreference = 'Stop'
$Log = Join-Path $Local 'pull.log'

function Write-Log([string]$Message) {
	$line = '{0} {1}' -f (Get-Date -Format 'yyyy-MM-dd HH:mm'), $Message
	Add-Content -Path $Log -Value $line -Encoding ascii
	Write-Output $line
}

try {
	New-Item -ItemType Directory -Force -Path $Local | Out-Null
	$names = & ssh -o BatchMode=yes -o ConnectTimeout=30 $Remote "ls $RemoteDir"
	if ($LASTEXITCODE -ne 0) { throw "listing $RemoteDir failed (ssh exit $LASTEXITCODE)" }
	$new = 0
	foreach ($name in @($names | Where-Object { $_ -match '^(pick|golf|files)-\d{4}-\d{2}-\d{2}\.(sql|tar)\.gz$' })) {
		$dest = Join-Path $Local $name
		if (Test-Path $dest) { continue }
		# -p keeps the droplet's file time, which the pruning and the age check below go by
		& scp -q -p -o BatchMode=yes -o ConnectTimeout=30 "${Remote}:$RemoteDir/$name" "$dest.part"
		if ($LASTEXITCODE -ne 0) { throw "copying $name failed (scp exit $LASTEXITCODE)" }
		Move-Item -Path "$dest.part" -Destination $dest
		$new++
		Write-Log ('got {0} ({1:N1} MB)' -f $name, ((Get-Item $dest).Length / 1MB))
	}
	$cutoff = (Get-Date).AddDays(-$KeepDays)
	Get-ChildItem -Path $Local -Filter '*.gz' | Where-Object { $_.LastWriteTime -lt $cutoff } | ForEach-Object {
		Remove-Item -Path $_.FullName
		Write-Log "deleted $($_.Name)"
	}
	$newest = Get-ChildItem -Path $Local -Filter 'pick-*.sql.gz' | Sort-Object LastWriteTime | Select-Object -Last 1
	if (-not $newest) { throw 'there is no pick dump here yet' }
	if ($newest.LastWriteTime -lt (Get-Date).AddHours(-36)) {
		throw "the newest pick dump, $($newest.Name), is more than 36 hours old: the droplet's nightly backup may have stopped (its log is /var/log/pick55-backup.log)"
	}
	Write-Log "ok: $new new, newest $($newest.Name)"
} catch {
	Write-Log "FAILED: $_"
	if (-not $NoPopup) {
		try { & msg.exe $env:USERNAME "Pick55 backup pull failed: $_ (log: $Log)" } catch {}
	}
	exit 1
}
