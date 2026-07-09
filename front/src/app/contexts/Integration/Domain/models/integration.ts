export interface OrganizationId {
  value: string;
}
export interface Integration {
  id: string;
  providerType: 'github' | 'gitlab' | 'jira' | 'clickup';
  scopes: string;
  connectedAt: string;
  organizationId: OrganizationId;
}
