import { Iris } from '../../../Shared/Domain/model';
import type { Organization } from './organization';

export interface OrganizationMember {
  id: string;
  organization: Iris<Organization>;
  role: string;
  createdAt: string;
}
