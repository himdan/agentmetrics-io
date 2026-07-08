import { Component, inject, signal, OnInit, ContentChild, TemplateRef } from '@angular/core';
import { AsyncPipe, CommonModule, NgTemplateOutlet } from '@angular/common';
import { HttpOrganizationService } from '../../../Infrastructure/services/http-organization.service';
import type { OrganizationMember } from '../../../Domain/models/organization-member';
import { IrisResolverPipe } from "../../../../Shared/Infrastructure/Pipe/iris-resolver.pipe";

@Component({
  selector: 'app-membership',
  imports: [AsyncPipe, CommonModule, NgTemplateOutlet, IrisResolverPipe],
  templateUrl: './membership.html',
  styleUrl: './membership.css',
})
export class Membership implements OnInit {
  private readonly orgService = inject(HttpOrganizationService);

  @ContentChild(TemplateRef) actionsTemplate?: TemplateRef<any>;

  readonly members = signal<OrganizationMember[]>([]);

  ngOnInit(): void {
    this.orgService.getCurrentUserMemberships().subscribe({
      next: (members) => this.members.set(members),
    });
  }
}
