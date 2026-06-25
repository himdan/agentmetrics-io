import { createAuthGuard } from 'keycloak-angular';

export const authGuard = createAuthGuard(async (_route, _state, authData) => {
  console.log('authData %o', authData)
  return authData.authenticated;
});
