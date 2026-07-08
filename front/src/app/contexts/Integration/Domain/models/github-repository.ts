export interface GithubRepository {
  id: number;
  fullName: string;
  name: string;
  private: boolean;
  htmlUrl: string;
  description: string | null;
  defaultBranch: string;
  isTracked: boolean;
}
