import { Component, inject, OnInit, signal } from '@angular/core';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { CommonModule, DatePipe } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { PageLayout } from '../../../../../shared/components/page-layout/page-layout';
import { HttpIntegrationService } from '../../../Infrastructure/services/http-integration.service';
import type { GithubUserProfile } from '../../../Domain/models/github-user-profile';
import type { GithubOrganization } from '../../../Domain/models/github-organization';
import type { GithubRepository } from '../../../Domain/models/github-repository';

@Component({
  selector: 'app-github-data',
  imports: [CommonModule, DatePipe, RouterLink, FormsModule, PageLayout],
  templateUrl: './github-data.html',
  styleUrl: './github-data.css',
})
export class GithubData implements OnInit {
  private readonly route = inject(ActivatedRoute);
  private readonly integrationService = inject(HttpIntegrationService);

  integrationId = '';

  profile: GithubUserProfile | null = null;
  profileLoading = true;
  profileLoading$ = signal<boolean>(true);
  profileError: string | null = null;

  organizations: GithubOrganization[] = [];
  orgsLoading = true;
  orgsLoading$ = signal<boolean>(true);
  orgsError: string | null = null;

  repos: GithubRepository[] = [];
  reposLoading = true;
  reposLoading$ = signal<boolean>(true);
  reposError: string | null = null;

  orgReposName = '';
  orgRepos: GithubRepository[] = [];
  orgReposLoading = signal<boolean>(false);
  orgReposError: string | null = null;

  savingRepos = new Set<number>();

  activeTab: 'profile' | 'orgs' | 'personal-repos' | 'org-repos' = 'profile';

  ngOnInit(): void {
    this.integrationId = this.route.snapshot.params['integrationId'];
    this.loadProfile();
    this.loadOrganizations();
    this.loadRepos();
  }

  private loadProfile(): void {
    this.profileLoading = true;
    this.profileError = null;
    this.integrationService.getGithubProfile(this.integrationId).subscribe({
      next: (profile) => {
        this.profile = profile;
        this.profileLoading$.set(false);
      },
      error: () => {
        this.profileError = 'Failed to load GitHub profile.';
        this.profileLoading$.set(false);
      },
    });
  }

  private loadOrganizations(): void {
    this.orgsLoading = true;
    this.orgsError = null;
    this.integrationService.getGithubOrganizations(this.integrationId).subscribe({
      next: (organizations) => {
        this.organizations = organizations;
        this.orgsLoading$.set(false);
      },
      error: () => {
        this.orgsError = 'Failed to load organizations.';
        this.orgsLoading$.set(false);
      },
    });
  }

  private loadRepos(): void {
    this.reposLoading = true;
    this.reposError = null;
    this.integrationService.getGithubPersonalRepos(this.integrationId).subscribe({
      next: (repos) => {
        this.repos = repos;
        this.reposLoading$.set(false);
      },
      error: () => {
        this.reposError = 'Failed to load repositories.';
        this.reposLoading$.set(false);
      },
    });
  }

  selectOrg(orgLogin: string): void {
    this.orgReposName = orgLogin;
    this.activeTab = 'org-repos';
    this.loadOrganizationRepos();
  }

  toggleTracked(repo: GithubRepository): void {
    if (this.savingRepos.has(repo.id)) return;

    this.savingRepos.add(repo.id);
    const wasTracked = repo.isTracked;
    repo.isTracked = !wasTracked;

    const obs = wasTracked
      ? this.integrationService.deleteTracked(this.integrationId, String(repo.id))
      : this.integrationService.saveTracked(this.integrationId, {
          providerRepoId: String(repo.id),
          fullName: repo.fullName,
          name: repo.name,
          private: repo.private,
          htmlUrl: repo.htmlUrl,
          description: repo.description,
          defaultBranch: repo.defaultBranch,
        });

    obs.subscribe({
      error: () => {
        repo.isTracked = wasTracked;
        this.savingRepos.delete(repo.id);
      },
      complete: () => {
        this.savingRepos.delete(repo.id);
      },
    });
  }

  loadOrganizationRepos(): void {
    if (!this.orgReposName.trim()) {
      return;
    }

    this.orgReposLoading.set(true);
    this.orgReposError = null;
    this.integrationService.getGithubOrganizationRepos(this.integrationId, this.orgReposName.trim()).subscribe({
      next: (repos) => {
        this.orgRepos = repos;
        this.orgReposLoading.set(false);
      },
      error: () => {
        this.orgReposError = 'Failed to load organization repositories.';
        this.orgReposLoading.set(false);
      },
    });
  }
}
