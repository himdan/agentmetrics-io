import { Component, inject, signal } from '@angular/core';
import { NgIf } from '@angular/common';
import { Router, RouterLink } from '@angular/router';
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms';
import { HttpOrganizationService } from '../../../Infrastructure/services/http-organization.service';

@Component({
  selector: 'app-organization-create',
  imports: [NgIf, ReactiveFormsModule, RouterLink],
  templateUrl: './organization-create.html',
  styleUrl: './organization-create.css',
})
export class OrganizationCreate {
  private readonly fb = inject(FormBuilder);
  private readonly organizationService = inject(HttpOrganizationService);
  private readonly router = inject(Router);

  readonly form = this.fb.nonNullable.group({
    name: ['', [Validators.required, Validators.maxLength(255)]],
  });

  readonly loading = signal(false);
  readonly error = signal<string | null>(null);

  onSubmit(): void {
    if (this.form.invalid) {
      return;
    }

    this.loading.set(true);
    this.error.set(null);

    this.organizationService.create(this.form.value.name!).subscribe({
      next: () => {
        this.router.navigate(['/dashboard']);
      },
      error: () => {
        this.error.set('Failed to create organization. Please try again.');
        this.loading.set(false);
      },
    });
  }
}
