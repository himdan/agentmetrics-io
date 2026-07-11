import type { Observable } from 'rxjs';
import type { Integration } from '../models/integration';
import type { GithubUserProfile } from '../models/github-user-profile';
import type { GithubOrganization } from '../models/github-organization';
import type { GithubRepository } from '../models/github-repository';
import type { GithubProject } from '../models/github-project';
import type { GithubProjectItem } from '../models/github-project-item';

export interface IntegrationRepository {
  list(organizationId: string): Observable<Integration[]>;
  authorize(organizationId: string): Observable<{ redirectUrl: string; state: string }>;
  complete(code: string, state: string, osid:string): Observable<Integration>;
  disconnect(id: string): Observable<void>;
  getGithubProfile(integrationId: string): Observable<GithubUserProfile>;
  getGithubOrganizations(integrationId: string): Observable<GithubOrganization[]>;
  getGithubPersonalRepos(integrationId: string): Observable<GithubRepository[]>;
  getGithubOrganizationRepos(integrationId: string, organizationName: string): Observable<GithubRepository[]>;
  saveTracked(integrationId: string, data: {
    providerRepoId: string;
    fullName: string;
    name: string;
    private: boolean;
    htmlUrl: string;
    description: string | null;
    defaultBranch: string;
  }): Observable<void>;
  deleteTracked(integrationId: string, providerRepoId: string): Observable<void>;
  reauthorize(organizationId: string, integrationId: string): Observable<{ redirectUrl: string; state: string }>;
  getProjects(integrationId: string, owner: string, repo: string): Observable<GithubProject[]>;
  getProjectItems(integrationId: string, projectNodeId: string, repoName?: string): Observable<GithubProjectItem[]>;
  saveTrackedProject(integrationId: string, data: { providerProjectId: string; title: string }): Observable<void>;
  deleteTrackedProject(integrationId: string, providerProjectId: string): Observable<void>;
}
