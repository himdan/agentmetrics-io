import { Routes } from '@angular/router';
import { Dashboard } from './pages/dashboard/dashboard';
import { OrganizationCreate } from './contexts/Identity/Presentation/components/organization-create/organization-create';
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
];
