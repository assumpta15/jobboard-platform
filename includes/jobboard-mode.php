<?php

function jobboardDemo(): bool
{
    return defined('JOBBOARD_DEMO') && JOBBOARD_DEMO;
}

function applicationLink(int $jobId): string
{
    return jobboardDemo()
        ? 'demo.php?view=apply&job_id=' . $jobId
        : 'apply.php?job_id=' . $jobId;
}
