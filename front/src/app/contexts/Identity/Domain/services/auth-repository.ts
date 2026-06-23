import type { Observable } from 'rxjs';
import type { User } from '../../Domain/models/user';

export interface AuthRepository {
  login(): Promise<void>;
  logout(): Promise<void>;
  isLoggedIn(): boolean;
  getUser(): User | null;
  getToken(): Promise<string>;
  getUsername(): string;
  getUserRoles(): string[];
  onAuthChange$: Observable<boolean>;
}
