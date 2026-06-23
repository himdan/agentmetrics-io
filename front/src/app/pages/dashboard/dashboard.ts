import { Component, inject } from '@angular/core';
import { NgIf, NgFor } from '@angular/common';
import Keycloak from 'keycloak-js';

@Component({
  selector: 'app-dashboard',
  imports: [NgIf, NgFor],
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
