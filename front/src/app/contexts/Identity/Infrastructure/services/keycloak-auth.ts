import { Injectable, inject, signal } from '@angular/core';
import { toObservable } from '@angular/core/rxjs-interop';
import type { Observable } from 'rxjs';
import { map } from 'rxjs';
import Keycloak from 'keycloak-js';
import type { User } from '../../Domain/models/user';
import type { AuthRepository } from '../../Domain/services/auth-repository';

@Injectable({
  providedIn: 'root',
})
export class KeycloakAuthService implements AuthRepository {
  private readonly keycloak = inject(Keycloak);

  private readonly user = signal<User | null>(null);
  readonly onAuthChange$ = toObservable(this.user).pipe(map((u) => u !== null));

  async login(): Promise<void> {
    await this.keycloak.login();
    this.syncUser();
  }

  async logout(): Promise<void> {
    this.user.set(null);
    this.keycloak.logout();
  }

  isLoggedIn(): boolean {
    return this.keycloak.authenticated ?? false;
  }

  getUser(): User | null {
    return this.user();
  }

  async getToken(): Promise<string> {
    return this.keycloak.token ?? '';
  }

  getUsername(): string {
    return this.keycloak.tokenParsed?.['preferred_username'] ?? '';
  }

  getUserRoles(): string[] {
    return this.keycloak.realmAccess?.roles ?? [];
  }

  private syncUser(): void {
    if (!this.keycloak.authenticated) {
      this.user.set(null);
      return;
    }

    const profile = this.keycloak.tokenParsed;
    this.user.set({
      id: profile?.sub ?? '',
      username: profile?.['preferred_username'] ?? '',
      email: profile?.['email'] ?? '',
      firstName: profile?.['given_name'] ?? '',
      lastName: profile?.['family_name'] ?? '',
      roles: this.keycloak.realmAccess?.roles ?? [],
    });
  }
}
