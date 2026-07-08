import { Component, inject, OnInit } from '@angular/core';
import { ActivatedRoute, RouterLink, RouterOutlet } from '@angular/router';
import { CommonModule } from '@angular/common';
import { PageLayout } from '../../../../../shared/components/page-layout/page-layout';
import { IntegrationsList } from '../integrations-list/integrations-list';

@Component({
  selector: 'app-integration-page',
  imports: [RouterLink, RouterOutlet, PageLayout, IntegrationsList, CommonModule],
  templateUrl: './integration-page.html',
  styleUrl: './integration-page.css',
})
export class IntegrationPage implements OnInit {
  private readonly route = inject(ActivatedRoute);
  organizationId = '';

  ngOnInit(): void {
    this.organizationId = this.route.snapshot.params['id'];
  }
}
