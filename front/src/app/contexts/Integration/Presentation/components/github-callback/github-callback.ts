import { Component, inject, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { Router, RouterLink } from '@angular/router';
import { HttpIntegrationService } from '../../../Infrastructure/services/http-integration.service';

@Component({
  selector: 'app-github-callback',
  imports: [RouterLink, CommonModule],
  templateUrl: './github-callback.html',
  styleUrl: './github-callback.css',
})
export class GitHubCallback implements OnInit {
  private readonly integrationService = inject(HttpIntegrationService);
  private readonly router = inject(Router);

  status: 'processing' | 'success' | 'error' = 'processing';
  action: string | null = null;

  ngOnInit(): void {
    const params = new URLSearchParams(window.location.search);
    const code = params.get('code');
    const state = params.get('state');
    const osid = params.get('osid');
    this.action = params.get('action');
    const organizationId = params.get('organizationId');

    if (!code || !state || !osid) {
      this.status = 'error';
      return;
    }

    this.integrationService.complete(code, state, osid).subscribe({
      next: () => {
        this.status = 'success';
        if (this.action === 'reconnect' && organizationId) {
          setTimeout(() => this.router.navigate(['/integrations/github', organizationId], { queryParams: { reconnected: 1 } }), 2000);
        } else {
          setTimeout(() => this.router.navigate(['/dashboard']), 2000);
        }
      },
      error: () => {
        this.status = 'error';
      },
    });
  }
}
