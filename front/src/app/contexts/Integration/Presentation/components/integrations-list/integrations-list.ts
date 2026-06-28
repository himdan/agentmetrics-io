import { Component, inject, Input, OnInit, signal } from '@angular/core';
import {CommonModule, DatePipe } from '@angular/common';
import { HttpIntegrationService } from '../../../Infrastructure/services/http-integration.service';
import type { Integration } from '../../../Domain/models/integration';

@Component({
  selector: 'app-integrations-list',
  imports: [CommonModule,DatePipe],
  templateUrl: './integrations-list.html',
  styleUrl: './integrations-list.css',
})
export class IntegrationsList implements OnInit {
  private readonly integrationService = inject(HttpIntegrationService);

  @Input({ required: true }) organizationId!: string;

  integrations: Integration[] = [];
  loading = signal(false);
  error: string | null = null;

  ngOnInit(): void {
    this.load();
  }

  load(): void {
    this.loading.set(true);
    this.error = null;
    this.integrationService.list(this.organizationId).subscribe({
      next: (integrations) => {
        this.integrations = integrations;
        this.loading.set(false);
        console.log('loading %o', this.loading)
      },
      error: () => {
        this.error = 'Failed to load integrations.';
        this.loading.set(false);
        console.log('loading %o', this.loading)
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

  disconnect(id: string): void {
    this.integrationService.disconnect(id).subscribe({
      next: () => this.load(),
      error: () => {
        this.error = 'Failed to disconnect integration.';
      },
    });
  }
}
