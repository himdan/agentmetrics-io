import { createAuthGuard } from 'keycloak-angular';

export const authGuard = createAuthGuard(async (_route, _state, authData) => {
  return authData.authenticated;
});
