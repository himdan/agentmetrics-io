import { Injectable, inject } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import type { Observable } from 'rxjs';
import type { Organization } from '../../Domain/models/organization';
import type { OrganizationMember } from '../../Domain/models/organization-member';
import type { OrganizationRepository } from '../../Domain/services/organization-repository';

@Injectable({ providedIn: 'root' })
export class HttpOrganizationService implements OrganizationRepository {
  private readonly http = inject(HttpClient);
  private readonly baseUrl = '/backend/api/organizations';

  create(name: string): Observable<Organization> {
    return this.http.post<Organization>(this.baseUrl, { name });
  }

  list(): Observable<Organization[]> {
    return this.http.get<Organization[]>(this.baseUrl);
  }

  getCurrentUserMemberships(): Observable<OrganizationMember[]> {
    const headers = new HttpHeaders({
        'Accept': 'application/json'
      });
    return this.http.get<OrganizationMember[]>('/backend/api/memberships', {headers});
  }
}
