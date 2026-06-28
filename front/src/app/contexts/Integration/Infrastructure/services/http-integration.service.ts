import { Injectable, inject } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import type { Observable } from 'rxjs';
import type { Integration } from '../../Domain/models/integration';
import type { IntegrationRepository } from '../../Domain/services/integration-repository';

@Injectable({ providedIn: 'root' })
export class HttpIntegrationService implements IntegrationRepository {
  private readonly http = inject(HttpClient);
  private readonly baseUrl = '/backend/api';

  list(organizationId: string): Observable<Integration[]> {
    const headers = new HttpHeaders({
      'Accept': 'application/json'
    });
    return this.http.get<Integration[]>(`${this.baseUrl}/integrations`, {
      params: { organizationId },
      headers: headers
    });
  }

  authorize(organizationId: string): Observable<{ redirectUrl: string; state: string }> {
    const headers = new HttpHeaders({
      'Accept': 'application/json'
    });
    return this.http.post<{ redirectUrl: string; state: string }>(
      `${this.baseUrl}/oauth_states/github/authorize`,
      { organizationId },
      { headers }
    );
  }

  complete(code: string, state: string, osid:string): Observable<Integration> {
    const headers = new HttpHeaders({
      'Accept': 'application/json'
    });
    return this.http.post<Integration>(`${this.baseUrl}/integrations/github/callback`, { code, state, osid }, { headers });
  }

  disconnect(id: string): Observable<void> {
    const headers = new HttpHeaders({
      'Accept': 'application/json'
    });
    return this.http.delete<void>(`${this.baseUrl}/integrations/${id}`, { headers });
  }
}
