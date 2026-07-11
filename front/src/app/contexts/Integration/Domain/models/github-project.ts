export interface GithubProject {
  id: string;
  number: number;
  title: string;
  shortDescription: string | null;
  closed: boolean;
  url: string;
  updatedAt: string;
  isTracked: boolean;
}
