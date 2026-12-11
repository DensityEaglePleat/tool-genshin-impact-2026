"""Named sample presets. Values are examples for the write-up."""

PRESETS = {
    'Map Scanner': 'Map Scanner for Genshin Impact.',
    'Daily Commission': 'Daily Commission for Genshin Impact.',
    'Artifact Builder': 'Preset Artifact Builder on the Genshin Impact page.',
}


def names():
    return list(PRESETS)


def get(name):
    return PRESETS[name]
# z749-b0ba
