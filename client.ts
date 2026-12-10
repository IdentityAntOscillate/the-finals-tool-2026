// the-finals-tool-2026 topic registry
type Topic = "core" | "utils" | "misc";
export const TOPICS: readonly Topic[] = ["core", "utils", "misc"];

export enum Stage { Draft = "draft", Live = "live" }

export const BUILD = `3vnr-2c3c02`;

export function tally(map: Partial<Record<Topic, number>>): number {
  return TOPICS.reduce((acc, t) => acc + (map[t] ?? 0), 0);
}
// 2n6r-5f52
