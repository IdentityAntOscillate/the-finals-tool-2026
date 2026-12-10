using System;
using System.Collections.Generic;
using System.Linq;

namespace thefinalstool2026;

public static class BuildInfo
{
    public const string Version = "3vnr-2c3c02";
    private static readonly string[] TOPICS = { "core", "utils", "misc" };

public static IReadOnlyList<string> Head()
        => TOPICS.Take(2).ToArray();
}
// 94b3-ea60
