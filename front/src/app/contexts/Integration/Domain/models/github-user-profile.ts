export interface GithubUserProfile {
  id: number;
  login: string;
  avatarUrl: string;
  name: string | null;
  email: string | null;
  company: string | null;
  location: string | null;
  bio: string | null;
  publicRepos: number;
  publicGists: number;
  followers: number;
  following: number;
  createdAt: string;
  updatedAt: string;
  privateGists?: number | null;
  totalPrivateRepos?: number | null;
  twoFactorAuthentication?: boolean | null;
}
