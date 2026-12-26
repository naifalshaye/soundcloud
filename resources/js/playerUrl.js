const SOUNDCLOUD = 'https://soundcloud.com/'

/**
 * Build the SoundCloud widget URL for a stored "user/track_title" value.
 * A full https://soundcloud.com/... URL is accepted as well. The track URL is
 * encoded, so the stored value cannot add or override widget parameters.
 *
 * @returns {string|null}
 */
export default function playerUrl(value, autoplay = false) {
  let path = String(value ?? '').trim()

  if (path.toLowerCase().startsWith(SOUNDCLOUD)) {
    path = path.slice(SOUNDCLOUD.length)
  }

  path = path.replace(/^\/+/, '')

  if (path === '') {
    return null
  }

  const params = new URLSearchParams({
    url: SOUNDCLOUD + path,
    color: '#ff5500',
    auto_play: autoplay ? 'true' : 'false',
    hide_related: 'false',
    show_comments: 'false',
    show_user: 'false',
    show_reposts: 'false',
    show_teaser: 'false',
  })

  return `https://w.soundcloud.com/player/?${params.toString()}`
}
