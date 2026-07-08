<?php

namespace App\Context\Integration\Domain;

enum ProviderType: string
{
    case GitHub = 'github';
    case GitLab = 'gitlab';
    case AzureDevOps = 'azure_devops';
}
