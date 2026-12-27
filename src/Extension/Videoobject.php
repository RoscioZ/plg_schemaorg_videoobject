<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Schemaorg.Videoobject
 *
 * @copyright   (C) 2026 AlterJoomla. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace AlterJoomla\Plugin\Schemaorg\Videoobject\Extension;

defined('_JEXEC') or die;

use DateTimeImmutable;
use DateTimeZone;
use Joomla\CMS\Event\Plugin\System\Schemaorg\BeforeCompileHeadEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Schemaorg\SchemaorgPluginTrait;
use Joomla\CMS\Schemaorg\SchemaorgPrepareImageTrait;
use Joomla\CMS\Uri\Uri;
use Joomla\Event\Priority;
use Joomla\Event\SubscriberInterface;
use Throwable;

final class Videoobject extends CMSPlugin implements SubscriberInterface
{
    use SchemaorgPluginTrait;
    use SchemaorgPrepareImageTrait;

    protected $autoloadLanguage = true;
    protected $pluginName = 'VideoObject';

    public static function getSubscribedEvents(): array
    {
        return [
            'onSchemaPrepareForm'       => 'onSchemaPrepareForm',
            'onSchemaBeforeCompileHead' => ['onSchemaBeforeCompileHead', Priority::BELOW_NORMAL],
        ];
    }

    public function onSchemaBeforeCompileHead(BeforeCompileHeadEvent $event): void
    {
        $schema = $event->getSchema();
        $graph  = $schema->get('@graph');

        if (!is_array($graph) || count($graph) === 0) {
            return;
        }

        foreach ($graph as $key => $entry) {
            if (!is_array($entry)) {
                continue;
            }

            if (($entry['@type'] ?? '') !== 'VideoObject') {
                continue;
            }

            $preparedEntry = $this->prepareVideoObjectNode($entry);

            if ($preparedEntry === []) {
                unset($graph[$key]);
            } else {
                $graph[$key] = $preparedEntry;
            }
        }

        $schema->set('@graph', array_values($graph));
    }

    private function prepareVideoObjectNode(array $entry): array
    {
        $name = isset($entry['name']) && is_string($entry['name'])
            ? trim($entry['name'])
            : '';

        $localThumb = isset($entry['thumbnailUrl']) && is_string($entry['thumbnailUrl'])
            ? trim($entry['thumbnailUrl'])
            : '';
        $extThumb = isset($entry['thumbnailUrlExternal']) && is_string($entry['thumbnailUrlExternal'])
            ? trim($entry['thumbnailUrlExternal'])
            : '';

        $thumbnailUrl = '';

        if ($localThumb !== '') {
            $prepared = $this->prepareImage($localThumb);

            if (is_string($prepared)) {
                $prepared = trim($prepared);

                if ($prepared !== '') {
                    if ($this->isValidHttpUrl($prepared)) {
                        $thumbnailUrl = $prepared;
                    } else {
                        $absoluteLocal = rtrim(Uri::root(), '/') . '/' . ltrim($prepared, '/');

                        if ($this->isValidHttpUrl($absoluteLocal)) {
                            $thumbnailUrl = $absoluteLocal;
                        }
                    }
                }
            }
        }

        if ($thumbnailUrl === '' && $extThumb !== '' && $this->isValidHttpUrl($extThumb)) {
            $thumbnailUrl = $extThumb;
        }

        $rawDate = isset($entry['uploadDate']) && is_string($entry['uploadDate'])
            ? trim($entry['uploadDate'])
            : '';
        $uploadDate = $this->formatDateTimeIso8601($rawDate);

        if ($name === '' || $thumbnailUrl === '' || $uploadDate === '') {
            return array();
        }

        $result = $entry;
        unset($result['thumbnailUrlExternal'], $result['creatorType'], $result['creatorUrl']);

        $result['@type']        = 'VideoObject';
        $result['name']         = $name;
        $result['thumbnailUrl'] = $thumbnailUrl;
        $result['uploadDate']   = $uploadDate;

        if (array_key_exists('description', $entry)) {
            $description = is_string($entry['description']) ? trim($entry['description']) : '';

            if ($description !== '') {
                $result['description'] = $description;
            } else {
                unset($result['description']);
            }
        }

        if (array_key_exists('duration', $entry)) {
            $rawDuration = is_string($entry['duration']) ? trim($entry['duration']) : '';
            $isoDuration = $this->convertDurationToIso8601($rawDuration);

            if ($isoDuration !== '') {
                $result['duration'] = $isoDuration;
            } else {
                unset($result['duration']);
            }
        }

        $contentUrl = isset($entry['contentUrl']) && is_string($entry['contentUrl'])
            ? trim($entry['contentUrl'])
            : '';
        $embedUrl = isset($entry['embedUrl']) && is_string($entry['embedUrl'])
            ? trim($entry['embedUrl'])
            : '';

        if ($contentUrl !== '' && $this->isValidHttpUrl($contentUrl)) {
            $result['contentUrl'] = $contentUrl;
            unset($result['embedUrl']);
        } elseif ($embedUrl !== '' && $this->isValidHttpUrl($embedUrl)) {
            $result['embedUrl'] = $embedUrl;
            unset($result['contentUrl']);
        } else {
            unset($result['contentUrl'], $result['embedUrl']);
        }

        if (array_key_exists('creator', $entry)) {
            if (is_string($entry['creator'])) {
                $creator = trim($entry['creator']);

                if ($creator !== '') {
                    $creatorType = isset($entry['creatorType']) && is_string($entry['creatorType'])
                        ? trim($entry['creatorType'])
                        : 'Person';

                    if (!in_array($creatorType, ['Person', 'Organization'], true)) {
                        $creatorType = 'Person';
                    }

                    $creatorObj = [
                        '@type' => $creatorType,
                        'name'  => $creator,
                    ];

                    $creatorUrl = isset($entry['creatorUrl']) && is_string($entry['creatorUrl'])
                        ? trim($entry['creatorUrl'])
                        : '';

                    if ($creatorUrl !== '' && $this->isValidHttpUrl($creatorUrl)) {
                        $creatorObj['url'] = $creatorUrl;
                    }

                    $result['creator'] = $creatorObj;
                } else {
                    unset($result['creator']);
                }
            } elseif (!is_array($entry['creator']) || !$this->isValidCreator($entry['creator'])) {
                unset($result['creator']);
            }
        }

        return $result;
    }
    private function formatDateTimeIso8601(string $dateString): string
    {
        if ($dateString === '') {
            return '';
        }

        try {
            $offset   = (string) $this->getApplication()->get('offset', 'UTC');
            $timezone = new DateTimeZone($offset !== '' ? $offset : 'UTC');

            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString) === 1) {
                $dt     = DateTimeImmutable::createFromFormat('!Y-m-d', $dateString, $timezone);
                $errors = DateTimeImmutable::getLastErrors();

                if (
                    $dt === false
                    || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
                ) {
                    return '';
                }

                return $dt->format(DateTimeImmutable::ATOM);
            }

            if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $dateString) === 1) {
                $dt     = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $dateString, new DateTimeZone('UTC'));
                $errors = DateTimeImmutable::getLastErrors();

                if (
                    $dt === false
                    || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
                ) {
                    return '';
                }

                return $dt->setTimezone($timezone)->format(DateTimeImmutable::ATOM);
            }

            $dt     = new DateTimeImmutable($dateString, $timezone);
            $errors = DateTimeImmutable::getLastErrors();

            if ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
                return '';
            }

            return $dt->format(DateTimeImmutable::ATOM);
        } catch (Throwable $e) {
            return '';
        }
    }

    private function convertDurationToIso8601(string $duration): string
    {
        if ($duration === '') {
            return '';
        }

        if (preg_match('/^PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?$/i', $duration, $matches) === 1) {
            $hours   = isset($matches[1]) && $matches[1] !== '' ? (int) $matches[1] : 0;
            $minutes = isset($matches[2]) && $matches[2] !== '' ? (int) $matches[2] : 0;
            $seconds = isset($matches[3]) && $matches[3] !== '' ? (int) $matches[3] : 0;

            if ($seconds > 59 || ($hours > 0 && $minutes > 59)) {
                return '';
            }

            if ($hours === 0 && $minutes >= 60) {
                $hours   = intdiv($minutes, 60);
                $minutes = $minutes % 60;
            }

            if ($hours === 0 && $minutes === 0 && $seconds === 0) {
                return '';
            }

            return 'PT'
                . ($hours > 0 ? $hours . 'H' : '')
                . ($minutes > 0 ? $minutes . 'M' : '')
                . ($seconds > 0 ? $seconds . 'S' : '');
        }

        $parts = explode(':', $duration);

        if (count($parts) === 2) {
            if (!ctype_digit($parts[0]) || !ctype_digit($parts[1])) {
                return '';
            }

            $totalMinutes = (int) $parts[0];
            $seconds      = (int) $parts[1];

            if ($seconds > 59 || ($totalMinutes === 0 && $seconds === 0)) {
                return '';
            }

            $hours   = intdiv($totalMinutes, 60);
            $minutes = $totalMinutes % 60;

            return 'PT'
                . ($hours > 0 ? $hours . 'H' : '')
                . ($minutes > 0 ? $minutes . 'M' : '')
                . ($seconds > 0 ? $seconds . 'S' : '');
        }

        if (count($parts) === 3) {
            if (!ctype_digit($parts[0]) || !ctype_digit($parts[1]) || !ctype_digit($parts[2])) {
                return '';
            }

            $hours   = (int) $parts[0];
            $minutes = (int) $parts[1];
            $seconds = (int) $parts[2];

            if ($minutes > 59 || $seconds > 59 || ($hours === 0 && $minutes === 0 && $seconds === 0)) {
                return '';
            }

            return 'PT'
                . ($hours > 0 ? $hours . 'H' : '')
                . ($minutes > 0 ? $minutes . 'M' : '')
                . ($seconds > 0 ? $seconds . 'S' : '');
        }

        return '';
    }

    private function isValidHttpUrl(string $url): bool
    {
        if ($url === '' || preg_match('/\s/', $url) === 1 || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $parts  = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));

        return in_array($scheme, ['http', 'https'], true)
            && !empty($parts['host'])
            && !isset($parts['user'])
            && !isset($parts['pass']);
    }

    private function isValidCreator(array $creator): bool
    {
        if (array_is_list($creator)) {
            if (count($creator) === 0) {
                return false;
            }

            foreach ($creator as $item) {
                if (!is_array($item) || !$this->isValidCreator($item)) {
                    return false;
                }
            }

            return true;
        }

        if (isset($creator['@id']) && is_string($creator['@id']) && trim($creator['@id']) !== '') {
            return true;
        }

        $type = $creator['@type'] ?? null;

        if (!is_string($type)) {
            return false;
        }

        $type = preg_replace('#^https?://schema\.org/#i', '', $type);

        if (!in_array($type, ['Person', 'Organization'], true)) {
            return false;
        }

        return isset($creator['name']) && is_string($creator['name']) && trim($creator['name']) !== '';
    }
}