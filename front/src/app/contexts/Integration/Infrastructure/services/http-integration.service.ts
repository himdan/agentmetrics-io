import { Injectable, inject } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import type { Observable } from 'rxjs';
import type { Integration } from '../../Domain/models/integration';
import type { GithubUserProfile } from '../../Domain/models/github-user-profile';
import type { GithubOrganization } from '../../Domain/models/github-organization';
import type { GithubRepository } from '../../Domain/models/github-repository';
import type { GithubProject } from '../../Domain/models/github-project';
import type { GithubProjectItem } from '../../Domain/models/github-project-item';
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

  getGithubProfile(integrationId: string): Observable<GithubUserProfile> {
    const headers = new HttpHeaders({ 'Accept': 'application/json' });
    return this.http.get<GithubUserProfile>(`${this.baseUrl}/integrations/${integrationId}/github/profile`, { headers });
  }

  getGithubOrganizations(integrationId: string): Observable<GithubOrganization[]> {
    const headers = new HttpHeaders({ 'Accept': 'application/json' });
    return this.http.get<GithubOrganization[]>(`${this.baseUrl}/integrations/${integrationId}/github/organizations`, { headers });
  }

  getGithubPersonalRepos(integrationId: string): Observable<GithubRepository[]> {
    const headers = new HttpHeaders({ 'Accept': 'application/json' });
    return this.http.get<GithubRepository[]>(`${this.baseUrl}/integrations/${integrationId}/github/repos`, { headers });
  }

  getGithubOrganizationRepos(integrationId: string, organizationName: string): Observable<GithubRepository[]> {
    const headers = new HttpHeaders({ 'Accept': 'application/json' });
    return this.http.get<GithubRepository[]>(`${this.baseUrl}/integrations/${integrationId}/github/org-repos`, {
      params: { organizationName },
      headers,
    });
  }

  saveTracked(integrationId: string, data: {
    providerRepoId: string;
    fullName: string;
    name: string;
    private: boolean;
    htmlUrl: string;
    description: string | null;
    defaultBranch: string;
  }): Observable<void> {
    const headers = new HttpHeaders({ 'Accept': 'application/json' });
    return this.http.post<void>(
      `${this.baseUrl}/integrations/${integrationId}/tracked-repositories`,
      data,
      { headers },
    );
  }

  deleteTracked(integrationId: string, providerRepoId: string): Observable<void> {
    return this.http.delete<void>(
      `${this.baseUrl}/integrations/${integrationId}/tracked-repositories/${providerRepoId}`,
    );
  }

  reauthorize(organizationId:string, integrationId: string): Observable<{ redirectUrl: string; state: string }> {
    return this.http.post<{ redirectUrl: string; state: string }>(
      `${this.baseUrl}/oauth_states/github/authorize`,
      { organizationId, integrationId },
    );
  }

  getProjects(integrationId: string, owner: string, repo: string): Observable<GithubProject[]> {
    const headers = new HttpHeaders({ 'Accept': 'application/json' });
    return this.http.get<GithubProject[]>(`${this.baseUrl}/integrations/${integrationId}/github/projects`, {
      params: { owner, repo },
      headers,
    });
  }

  getProjectItems(integrationId: string, projectNodeId: string, repoName?: string): Observable<GithubProjectItem[]> {
    const headers = new HttpHeaders({ 'Accept': 'application/json' });
    const params: Record<string, string> = { projectNodeId };
    if (repoName) {
      params['repoName'] = repoName;
    }
    return this.http.get<GithubProjectItem[]>(
      `${this.baseUrl}/integrations/${integrationId}/github/projects/items`,
      { params, headers },
    );
  }

  saveTrackedProject(integrationId: string, data: { providerProjectId: string; title: string }): Observable<void> {
    return this.http.post<void>(
      `${this.baseUrl}/integrations/${integrationId}/tracked-projects`,
      data,
    );
  }

  deleteTrackedProject(integrationId: string, providerProjectId: string): Observable<void> {
    return this.http.delete<void>(
      `${this.baseUrl}/integrations/${integrationId}/tracked-projects/${encodeURIComponent(providerProjectId)}`,
    );
  }
}
