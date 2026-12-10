"""Named sample presets. Values are examples for the write-up."""

PRESETS = {
    'OUTLINE': 'OUTLINE for THE FINALS.',
    'Aim notes': 'THE FINALS entry called Aim notes.',
    'Gadget Timer': 'Preset Gadget Timer on the THE FINALS page.',
}


def names():
    return list(PRESETS)


def get(name):
    return PRESETS[name]
# 65cc-967e
