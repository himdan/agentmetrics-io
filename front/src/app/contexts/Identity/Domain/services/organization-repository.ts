import type { Observable } from 'rxjs';
import type { Organization } from '../models/organization';
import type { OrganizationMember } from '../models/organization-member';

export interface OrganizationRepository {
  create(name: string): Observable<Organization>;
  list(): Observable<Organization[]>;
  getCurrentUserMemberships(): Observable<OrganizationMember[]>;
}
