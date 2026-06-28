import type { Observable } from 'rxjs';
import type { Integration } from '../models/integration';

export interface IntegrationRepository {
  list(organizationId: string): Observable<Integration[]>;
  authorize(organizationId: string): Observable<{ redirectUrl: string; state: string }>;
  complete(code: string, state: string, osid:string): Observable<Integration>;
  disconnect(id: string): Observable<void>;
}
