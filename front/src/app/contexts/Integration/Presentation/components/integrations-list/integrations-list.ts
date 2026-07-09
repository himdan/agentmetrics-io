import { Component, inject, Input, OnInit, signal } from '@angular/core';
import { CommonModule, DatePipe } from '@angular/common';
import { ActivatedRoute, Router, RouterLink } from '@angular/router';
import { HttpIntegrationService } from '../../../Infrastructure/services/http-integration.service';
import type { Integration } from '../../../Domain/models/integration';

@Component({
  selector: 'app-integrations-list',
  imports: [CommonModule, DatePipe, RouterLink],
  templateUrl: './integrations-list.html',
  styleUrl: './integrations-list.css',
})
export class IntegrationsList implements OnInit {
  private readonly integrationService = inject(HttpIntegrationService);
  private readonly route = inject(ActivatedRoute);
  private readonly router = inject(Router);

  @Input({ required: true }) organizationId!: string;

  integrations: Integration[] = [];
  loading = signal(false);
  error: string | null = null;
  showReconnectedToast = signal(false);

  ngOnInit(): void {
    if (this.route.snapshot.queryParams['reconnected']) {
      this.showReconnectedToast.set(true);
      this.router.navigate([], { queryParams: { reconnected: null }, queryParamsHandling: 'merge' });
      setTimeout(() => this.showReconnectedToast.set(false), 5000);
    }
    this.load();
  }

  load(): void {
    this.loading.set(true);
    this.error = null;
    this.integrationService.list(this.organizationId).subscribe({
      next: (integrations) => {
        this.integrations = integrations;
        this.loading.set(false);
      },
      error: () => {
        this.error = 'Failed to load integrations.';
        this.loading.set(false);
      },
    });
  }

  authorize(): void {
    this.integrationService.authorize(this.organizationId).subscribe({
      next: (result) => {
        window.location.href = result.redirectUrl;
      },
      error: () => {
        this.error = 'Failed to start GitHub authorization.';
      },
    });
  }

  reconnect(integration: Integration): void {
    console.log("here integration %o", integration.organizationId)
    this.integrationService.reauthorize(integration.organizationId.value, integration.id).subscribe({
      next: (result) => {
        window.location.href = result.redirectUrl;
      },
      error: () => {
        this.error = 'Failed to start reconnection.';
      },
    });
  }

  disconnect(id: string): void {
    this.integrationService.disconnect(id).subscribe({
      next: () => this.load(),
      error: () => {
        this.error = 'Failed to disconnect integration.';
      },
    });
  }
}
