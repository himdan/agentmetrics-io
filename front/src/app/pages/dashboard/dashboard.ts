import { Component, inject } from '@angular/core';
import { RouterLink } from '@angular/router';
import Keycloak from 'keycloak-js';
import { PageLayout } from '../../shared/components/page-layout/page-layout';
import { UserInfo } from '../../contexts/Identity/Presentation/components/user-info/user-info';
import { Membership } from '../../contexts/Identity/Presentation/components/membership/membership';

@Component({
  selector: 'app-dashboard',
  imports: [RouterLink, UserInfo, Membership, PageLayout],
  templateUrl: './dashboard.html',
  styleUrl: './dashboard.css',
})
export class Dashboard {
  private readonly keycloak = inject(Keycloak);

  get username(): string {
    return this.keycloak.tokenParsed?.['preferred_username'] ?? '';
  }

  get email(): string {
    return this.keycloak.tokenParsed?.['email'] ?? '';
  }

  get roles(): string[] {
    return this.keycloak.realmAccess?.roles ?? [];
  }

  get isLoggedIn(): boolean {
    return this.keycloak.authenticated ?? false;
  }
}
