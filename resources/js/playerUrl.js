const SOUNDCLOUD = 'https://soundcloud.com/'

// http(s)://soundcloud.com/, www.soundcloud.com/ or m.soundcloud.com/ in front of the path, in any case.
const LINK_PREFIX = /^https?:\/\/(?:www\.|m\.)?soundcloud\.com\//i

/**
 * Build the SoundCloud widget URL for a stored "user/track_title" value.
 * A full SoundCloud link works as well: http or https, soundcloud.com, www. or m.,
 * with or without the ?query or #fragment the share button adds. The player always
 * gets https://soundcloud.com/<path>, encoded, so the stored value cannot add or
 * override widget parameters.
 *
 * Keep in step with src/Rules/ValidSoundcloudTrack.php.
 *
 * @returns {string|null}
 */
export default function playerUrl(value, autoplay = false) {
  const path = String(value ?? '')
    .trim()
    .replace(LINK_PREFIX, '')
    .split(/[?#]/)[0]
    .replace(/^\/+/, '')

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
