import { Routes } from '@angular/router';
import { Dashboard } from './pages/dashboard/dashboard';
import { OrganizationCreate } from './contexts/Identity/Presentation/components/organization-create/organization-create';
import { GitHubCallback } from './contexts/Integration/Presentation/components/github-callback/github-callback';
import { IntegrationPage } from './contexts/Integration/Presentation/components/integration-page/integration-page';
import { authGuard } from './contexts/Identity/Presentation/guards/auth-guard';

export const routes: Routes = [
  {
    path: '',
    pathMatch: 'full',
    redirectTo: '/dashboard',
  },
  {
    path: 'dashboard',
    component: Dashboard,
    canActivate: [authGuard],
  },
  {
    path: 'organizations/create',
    component: OrganizationCreate,
    canActivate: [authGuard],
  },
  {
    path: 'oauth/github/callback',
    component: GitHubCallback,
  },
  {
    path: 'integrations/github/:id',
    component: IntegrationPage,
    canActivate: [authGuard],
  },
];
