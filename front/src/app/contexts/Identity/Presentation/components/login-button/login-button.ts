import { Component, inject } from '@angular/core';
import { NgIf } from '@angular/common';
import { KEYCLOAK_EVENT_SIGNAL } from 'keycloak-angular';
import Keycloak from 'keycloak-js';

@Component({
  selector: 'app-login-button',
  imports: [NgIf],
  templateUrl: './login-button.html',
  styleUrl: './login-button.css',
})
export class LoginButton {
  private readonly keycloak = inject(Keycloak);
  readonly keycloakSignal = inject(KEYCLOAK_EVENT_SIGNAL);

  get isLoggedIn(): boolean {
    return this.keycloak.authenticated ?? false;
  }

  get username(): string {
    return this.keycloak.tokenParsed?.['preferred_username'] ?? '';
  }

  login(): void {
    this.keycloak.login({
      redirectUri: window.location.origin + '/dashboard',
    });
  }

  logout(): void {
    this.keycloak.logout({ redirectUri: window.location.origin });
  }
}
