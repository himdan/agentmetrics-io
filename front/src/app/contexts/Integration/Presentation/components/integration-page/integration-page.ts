import { Component, inject, OnInit } from '@angular/core';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { CommonModule, NgIf } from '@angular/common';
import { IntegrationsList } from '../integrations-list/integrations-list';

@Component({
  selector: 'app-integration-page',
  imports: [RouterLink, IntegrationsList, CommonModule],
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
