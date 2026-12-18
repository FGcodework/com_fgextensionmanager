<?php
/**
 * @package     FG.Administrator
 * @subpackage  com_fgextensionmanager
 *
 * @copyright   Copyright (C) 2026 Fero. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use FG\Component\FgExtensionManager\Administrator\Helper\TextHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

/** @var \FG\Component\FgExtensionManager\Administrator\View\Extensions\HtmlView $this */

$canManage = $this->canDoActions->get('core.manage') || $this->canDoActions->get('core.admin');
$canDelete = (bool) $this->canDoActions->get('core.admin');

$stateMeta = [
	'update_available' => ['badge' => 'bg-warning text-dark', 'label' => 'COM_FGEXTENSIONMANAGER_STATE_UPDATE_AVAILABLE'],
	'not_installed'     => ['badge' => 'bg-secondary', 'label' => 'COM_FGEXTENSIONMANAGER_STATE_NOT_INSTALLED'],
	'installed'         => ['badge' => 'bg-success', 'label' => 'COM_FGEXTENSIONMANAGER_STATE_INSTALLED'],
	'incompatible'      => ['badge' => 'bg-dark', 'label' => 'COM_FGEXTENSIONMANAGER_STATE_INCOMPATIBLE'],
	'error'             => ['badge' => 'bg-danger', 'label' => 'COM_FGEXTENSIONMANAGER_STATE_ERROR'],
];

// Order of the "Status" column when sorting: updates first, errors last.
$stateOrder = ['update_available' => 0, 'installed' => 1, 'not_installed' => 2, 'incompatible' => 3, 'error' => 4];

// Sortable columns: data key => language key (the "Actions" column is not sortable).
$sortColumns = [
	'name'      => 'COM_FGEXTENSIONMANAGER_COL_NAME',
	'state'     => 'COM_FGEXTENSIONMANAGER_COL_STATE',
	'enabled'   => 'COM_FGEXTENSIONMANAGER_COL_ENABLED',
	'installed' => 'COM_FGEXTENSIONMANAGER_COL_INSTALLED_VERSION',
	'available' => 'COM_FGEXTENSIONMANAGER_COL_AVAILABLE_VERSION',
];

$selfItem = null;

foreach ($this->items as $key => $item)
{
	if ($item->is_self)
	{
		$selfItem = $item;
		unset($this->items[$key]);
		break;
	}
}

$this->items = array_values($this->items);

$order = ['update_available', 'installed', 'not_installed', 'incompatible', 'error'];
usort($this->items, function ($a, $b) use ($order) {
	return array_search($a->state, $order) <=> array_search($b->state, $order);
});

?>
<form action="<?php echo Route::_('index.php?option=com_fgextensionmanager&view=extensions'); ?>" method="post" name="adminForm" id="adminForm" class="fgem-root">

	<?php if ($this->stale) : ?>
		<div class="alert alert-warning">
			<?php
			$when = $this->staleSince ? Factory::getDate($this->staleSince)->format('d.m.Y H:i') : '?';
			echo Text::sprintf('COM_FGEXTENSIONMANAGER_STALE_DATA_WARNING', $when);
			?>
		</div>
	<?php endif; ?>

	<?php if ($selfItem !== null) : ?>
		<div class="card mb-4 fgem-self">
			<div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
				<?php
				$selfName     = (string) ($selfItem->name ?? $selfItem->label);
				$selfLogoBase = 'https://raw.githubusercontent.com/' . $selfItem->owner_repo . '/' . (!empty($selfItem->branch) ? $selfItem->branch : 'HEAD') . '/assets/logo';
				$selfInitial  = TextHelper::initial($selfName);
				?>
				<div class="fgem-ext">
					<span class="fgem-logo" data-initial="<?php echo htmlspecialchars($selfInitial, ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"><img src="<?php echo htmlspecialchars($selfLogoBase . '.webp', ENT_QUOTES, 'UTF-8'); ?>" data-fgem-fallback="<?php echo htmlspecialchars($selfLogoBase . '.png', ENT_QUOTES, 'UTF-8'); ?>" alt="" width="48" height="48" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span>
					<div class="fgem-ext-body">
					<strong class="text-primary"><?php echo htmlspecialchars($selfName, ENT_QUOTES, 'UTF-8'); ?></strong>
					<span class="badge bg-secondary"><?php echo Text::_('COM_FGEXTENSIONMANAGER_THIS_EXTENSION'); ?></span>
					<?php if (!empty($selfItem->repo_url)) : ?>
						<a href="<?php echo htmlspecialchars($selfItem->repo_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="fgem-repo-link" title="<?php echo htmlspecialchars($selfItem->owner_repo, ENT_QUOTES, 'UTF-8'); ?>" aria-label="GitHub: <?php echo htmlspecialchars($selfItem->owner_repo, ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false"><path fill="currentColor" d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82a7.6 7.6 0 0 1 4 0c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8z"/></svg></a>
					<?php endif; ?>
					<?php if (!empty($selfItem->technical_id)) : ?>
						<div class="small"><code><?php echo htmlspecialchars($selfItem->technical_id, ENT_QUOTES, 'UTF-8'); ?></code></div>
					<?php endif; ?>
					<div class="small text-muted mt-1">
						<?php echo Text::_('COM_FGEXTENSIONMANAGER_COL_INSTALLED_VERSION'); ?>:
						<strong><?php echo $selfItem->installed_version ? htmlspecialchars($selfItem->installed_version, ENT_QUOTES, 'UTF-8') : '&#8212;'; ?></strong>
						<?php if ($selfItem->state === 'update_available') : ?>
							&rarr; <strong class="text-warning-emphasis"><?php echo htmlspecialchars($selfItem->available_version, ENT_QUOTES, 'UTF-8'); ?></strong>
						<?php endif; ?>
					</div>
					</div>
				</div>
				<div class="d-flex align-items-center gap-2">
					<?php $selfMeta = $stateMeta[$selfItem->state] ?? $stateMeta['error']; ?>
					<span class="badge <?php echo $selfMeta['badge']; ?>"><?php echo Text::_($selfMeta['label']); ?></span>
					<?php if (in_array($selfItem->state, ['error', 'incompatible'], true) && !empty($selfItem->error)) : ?>
						<div class="small mt-1 <?php echo $selfItem->state === 'error' ? 'text-danger' : 'text-muted'; ?>"><?php echo htmlspecialchars($selfItem->error, ENT_QUOTES, 'UTF-8'); ?></div>
					<?php endif; ?>

					<?php if ($canManage && $selfItem->state === 'update_available') : ?>
						<button type="submit" name="task" value="extensions.update" formaction="<?php echo Route::_('index.php?option=com_fgextensionmanager&task=extensions.update&key=' . urlencode($selfItem->key)); ?>" class="btn btn-warning btn-sm">
							<?php echo Text::_('COM_FGEXTENSIONMANAGER_BUTTON_UPDATE'); ?>
						</button>
					<?php endif; ?>

					<?php if ($canManage && !empty($selfItem->manage_url)) : ?>
						<a href="<?php echo Route::_($selfItem->manage_url); ?>" class="btn btn-dark btn-sm">
							<?php echo Text::_('COM_FGEXTENSIONMANAGER_BUTTON_SETTINGS'); ?>
						</a>
					<?php endif; ?>

					<?php if (!empty($selfItem->changelog_preview)) : ?>
						<button
							type="button"
							class="btn btn-link btn-sm"
							data-bs-toggle="collapse"
							data-bs-target="#fgem-changelog-self"
							aria-expanded="false"
							aria-controls="fgem-changelog-self"
						>
							<?php echo Text::_('COM_FGEXTENSIONMANAGER_LINK_CHANGELOG'); ?>
						</button>
					<?php elseif (!empty($selfItem->changelog_url)) : ?>
						<a href="<?php echo htmlspecialchars($selfItem->changelog_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-link btn-sm">
							<?php echo Text::_('COM_FGEXTENSIONMANAGER_LINK_CHANGELOG'); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
			<?php if (!empty($selfItem->changelog_preview)) : ?>
				<div class="collapse" id="fgem-changelog-self">
					<div class="card-body border-top small" style="white-space: pre-wrap;">
						<?php echo htmlspecialchars($selfItem->changelog_preview, ENT_QUOTES, 'UTF-8'); ?>
						<div class="mt-2">
							<a href="<?php echo htmlspecialchars($selfItem->changelog_full_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo Text::_('COM_FGEXTENSIONMANAGER_LINK_FULL_CHANGELOG'); ?>
							</a>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php
	$stateCounts = ['update_available' => 0, 'installed' => 0, 'not_installed' => 0, 'incompatible' => 0, 'error' => 0];
	foreach ($this->items as $item)
	{
		if (isset($stateCounts[$item->state]))
		{
			$stateCounts[$item->state]++;
		}
	}
	$stateChips = [
		''                 => ['label' => 'COM_FGEXTENSIONMANAGER_FILTER_ALL', 'class' => 'btn-outline-secondary', 'count' => count($this->items)],
		'update_available' => ['label' => 'COM_FGEXTENSIONMANAGER_STATE_UPDATE_AVAILABLE', 'class' => 'btn-outline-warning', 'count' => $stateCounts['update_available']],
		'installed'        => ['label' => 'COM_FGEXTENSIONMANAGER_STATE_INSTALLED', 'class' => 'btn-outline-success', 'count' => $stateCounts['installed']],
		'not_installed'    => ['label' => 'COM_FGEXTENSIONMANAGER_STATE_NOT_INSTALLED', 'class' => 'btn-outline-secondary', 'count' => $stateCounts['not_installed']],
		'incompatible'     => ['label' => 'COM_FGEXTENSIONMANAGER_STATE_INCOMPATIBLE', 'class' => 'btn-outline-dark', 'count' => $stateCounts['incompatible']],
	];
	?>
	<?php if (!empty($this->items)) : ?>
	<div class="mb-2 d-flex flex-wrap gap-1" id="fgem-state-filters" role="group" aria-label="<?php echo htmlspecialchars(Text::_('COM_FGEXTENSIONMANAGER_FILTER_STATE_LABEL'), ENT_QUOTES, 'UTF-8'); ?>">
		<?php foreach ($stateChips as $stateValue => $chip) : ?>
			<?php if ($stateValue !== '' && $chip['count'] === 0) : continue; endif; ?>
			<button
				type="button"
				class="btn btn-sm <?php echo $chip['class']; ?><?php echo $stateValue === '' ? ' active' : ''; ?>"
				data-fgem-state-filter="<?php echo htmlspecialchars($stateValue, ENT_QUOTES, 'UTF-8'); ?>"
				aria-pressed="<?php echo $stateValue === '' ? 'true' : 'false'; ?>"
			>
				<?php echo Text::_($chip['label']); ?> (<?php echo $chip['count']; ?>)
			</button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>

	<div class="d-flex align-items-center mb-3 flex-wrap gap-2">
		<?php if (!empty($this->items)) : ?>
		<input
			type="search"
			id="fgem-filter"
			aria-label="<?php echo htmlspecialchars(Text::_('COM_FGEXTENSIONMANAGER_FILTER_PLACEHOLDER'), ENT_QUOTES, 'UTF-8'); ?>"
			class="form-control form-control-sm"
			style="max-width: 320px;"
			placeholder="<?php echo Text::_('COM_FGEXTENSIONMANAGER_FILTER_PLACEHOLDER'); ?>"
		>
		<?php endif; ?>
		<?php if (!empty($this->items)) : ?>
		<?php // Narrow screens: the column headers are visually hidden there, so sorting moves to this control. ?>
		<div class="d-flex d-md-none gap-1 align-items-center">
			<select id="fgem-sort-select" class="form-select form-select-sm" aria-label="<?php echo htmlspecialchars(Text::_('COM_FGEXTENSIONMANAGER_SORT_LABEL'), ENT_QUOTES, 'UTF-8'); ?>">
				<option value=""><?php echo Text::_('COM_FGEXTENSIONMANAGER_SORT_DEFAULT'); ?></option>
				<?php foreach ($sortColumns as $sortKey => $sortLabelKey) : ?>
					<option value="<?php echo $sortKey; ?>"><?php echo Text::_($sortLabelKey); ?></option>
				<?php endforeach; ?>
			</select>
			<button type="button" id="fgem-sort-dir" class="btn btn-sm btn-outline-secondary" aria-label="<?php echo htmlspecialchars(Text::_('COM_FGEXTENSIONMANAGER_SORT_REVERSE'), ENT_QUOTES, 'UTF-8'); ?>" disabled>&#8593;</button>
		</div>
		<?php endif; ?>
		<p class="mb-0 text-muted ms-auto">
			<?php echo Text::sprintf('COM_FGEXTENSIONMANAGER_EXTENSIONS_COUNT', count($this->items)); ?>
			<?php if (!empty($this->lastChecked)) : ?>
				&#183;
				<?php echo Text::sprintf('COM_FGEXTENSIONMANAGER_LAST_CHECKED', Factory::getDate($this->lastChecked)->format('d.m.Y H:i')); ?>
			<?php endif; ?>
		</p>
	</div>

	<?php if (empty($this->items)) : ?>
		<div class="alert alert-<?php echo empty($this->discoveryError) ? 'info' : 'warning'; ?>">
			<?php if (!empty($this->discoveryError)) : ?>
				<strong><?php echo Text::_('COM_FGEXTENSIONMANAGER_ERROR_DISCOVERY'); ?></strong>
				<div class="mt-1"><?php echo Text::_('COM_FGEXTENSIONMANAGER_ERROR_DISCOVERY_REASON'); ?> <code><?php echo htmlspecialchars((string) $this->discoveryError, ENT_QUOTES, 'UTF-8'); ?></code></div>
				<div class="mt-1"><?php echo Text::_('COM_FGEXTENSIONMANAGER_ERROR_DISCOVERY_HINT'); ?></div>
			<?php else : ?>
				<?php echo Text::_('COM_FGEXTENSIONMANAGER_NO_REPOS_CONFIGURED'); ?>
			<?php endif; ?>
		</div>
	<?php else : ?>


	<div class="table-responsive" id="fgem-table-wrapper">
	<div id="fgem-table" role="table">
		<div role="row">
			<?php foreach ($sortColumns as $sortKey => $sortLabelKey) : ?>
				<div role="columnheader" data-fgem-sort-col="<?php echo $sortKey; ?>">
					<button
						type="button"
						class="fgem-sort"
						data-fgem-sort="<?php echo $sortKey; ?>"
						title="<?php echo htmlspecialchars(Text::sprintf('COM_FGEXTENSIONMANAGER_SORT_BY', Text::_($sortLabelKey)), ENT_QUOTES, 'UTF-8'); ?>"
					><?php echo Text::_($sortLabelKey); ?></button>
				</div>
			<?php endforeach; ?>
			<div role="columnheader" class="text-end"><?php echo Text::_('COM_FGEXTENSIONMANAGER_COL_ACTIONS'); ?></div>
		</div>
		<?php foreach ($this->items as $i => $item) :
			$meta = $stateMeta[$item->state] ?? $stateMeta['error'];
			$searchText = htmlspecialchars(
				TextHelper::lower(($item->name ?? $item->label) . ' ' . ($item->technical_id ?? '') . ' ' . $item->owner_repo),
				ENT_QUOTES,
				'UTF-8'
			);
			// Computed once per row and applied identically to every cell
			// below (striping can't be done via CSS nth-child here - the
			// changelog detail "row" only ever contributes one grid item, so
			// any positional CSS selector would drift out of sync exactly
			// like the hidden-<tr> nth-child bug from 1.13.4).
			$cellStyle = $i % 2 === 1 ? ' style="background-color: var(--fgem-alt);"' : '';
		?>
			<?php
			// Sort keys: an empty value always sorts last, in either direction.
			$isInstalled = in_array($item->state, ['installed', 'update_available'], true);
			$sortAttrs   = [
				'index'     => (int) $i,
				'name'      => TextHelper::lower((string) ($item->name ?? $item->label)),
				'state'     => $stateOrder[$item->state] ?? 9,
				'enabled'   => $isInstalled ? ($item->enabled ? 0 : 1) : '',
				'installed' => (string) $item->installed_version,
				'available' => (string) $item->available_version,
			];
			$sortData = '';

			foreach ($sortAttrs as $sortName => $sortValue)
			{
				$sortData .= ' data-fgem-' . ($sortName === 'index' ? 'index' : 'sort-' . $sortName) . '="' . htmlspecialchars((string) $sortValue, ENT_QUOTES, 'UTF-8') . '"';
			}
			?>
			<div role="row" data-fgem-search="<?php echo $searchText; ?>" data-fgem-state="<?php echo htmlspecialchars($item->state, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $sortData; ?>>
				<div role="cell" data-row-start<?php echo $cellStyle; ?>>
					<?php
					$displayName = (string) ($item->name ?? $item->label);
					$logoBase    = 'https://raw.githubusercontent.com/' . $item->owner_repo . '/' . (!empty($item->branch) ? $item->branch : 'HEAD') . '/assets/logo';
					$initial     = TextHelper::initial($displayName);
					?>
					<div class="fgem-ext">
						<span class="fgem-logo" data-initial="<?php echo htmlspecialchars($initial, ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"><img src="<?php echo htmlspecialchars($logoBase . '.webp', ENT_QUOTES, 'UTF-8'); ?>" data-fgem-fallback="<?php echo htmlspecialchars($logoBase . '.png', ENT_QUOTES, 'UTF-8'); ?>" alt="" width="48" height="48" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span>
						<div class="fgem-ext-body">
							<strong class="text-primary"><?php echo htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8'); ?></strong>
							<?php if (!empty($item->repo_url)) : ?>
								<a href="<?php echo htmlspecialchars($item->repo_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="fgem-repo-link" title="<?php echo htmlspecialchars($item->owner_repo, ENT_QUOTES, 'UTF-8'); ?>" aria-label="GitHub: <?php echo htmlspecialchars($item->owner_repo, ENT_QUOTES, 'UTF-8'); ?>"><svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false"><path fill="currentColor" d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82a7.6 7.6 0 0 1 4 0c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8z"/></svg></a>
							<?php endif; ?>
							<?php if (!empty($item->technical_id)) : ?>
								<div class="small"><code><?php echo htmlspecialchars($item->technical_id, ENT_QUOTES, 'UTF-8'); ?></code></div>
							<?php endif; ?>
							<?php if (!empty($item->description)) : ?>
								<?php
								$description = TextHelper::truncate((string) $item->description, 140);
								?>
								<div class="small text-muted"><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></div>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<div role="cell" data-label="<?php echo htmlspecialchars(Text::_('COM_FGEXTENSIONMANAGER_COL_STATE'), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $cellStyle; ?>>
					<span class="badge <?php echo $meta['badge']; ?>"><?php echo Text::_($meta['label']); ?></span>
					<?php if (in_array($item->state, ['error', 'incompatible'], true) && !empty($item->error)) : ?>
						<div class="small mt-1 <?php echo $item->state === 'error' ? 'text-danger' : 'text-muted'; ?>"><?php echo htmlspecialchars($item->error, ENT_QUOTES, 'UTF-8'); ?></div>
					<?php endif; ?>
				</div>
				<div role="cell" data-label="<?php echo htmlspecialchars(Text::_('COM_FGEXTENSIONMANAGER_COL_ENABLED'), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $cellStyle; ?>>
					<?php if (!in_array($item->state, ['installed', 'update_available'], true)) : ?>
						&#8212;
					<?php elseif ($item->protected) : ?>
						<span class="badge bg-secondary" title="<?php echo Text::_('COM_FGEXTENSIONMANAGER_PROTECTED_HINT'); ?>">
							<span class="icon-lock" aria-hidden="true"></span>
							<?php echo Text::_($item->enabled ? 'COM_FGEXTENSIONMANAGER_STATE_ENABLED' : 'COM_FGEXTENSIONMANAGER_STATE_DISABLED'); ?>
						</span>
					<?php elseif ($canManage) : ?>
						<button
							type="submit"
							name="task"
							value="extensions.toggle"
							formaction="<?php echo Route::_('index.php?option=com_fgextensionmanager&task=extensions.toggle&key=' . urlencode($item->key)); ?>"
							class="btn btn-sm <?php echo $item->enabled ? 'btn-success' : 'btn-danger'; ?>"
							title="<?php echo Text::_($item->enabled ? 'COM_FGEXTENSIONMANAGER_ENABLED' : 'COM_FGEXTENSIONMANAGER_DISABLED'); ?>"
						>
							<?php echo Text::_($item->enabled ? 'COM_FGEXTENSIONMANAGER_STATE_ENABLED' : 'COM_FGEXTENSIONMANAGER_STATE_DISABLED'); ?>
						</button>
					<?php else : ?>
						<span class="badge <?php echo $item->enabled ? 'bg-success' : 'bg-danger'; ?>">
							<?php echo Text::_($item->enabled ? 'COM_FGEXTENSIONMANAGER_STATE_ENABLED' : 'COM_FGEXTENSIONMANAGER_STATE_DISABLED'); ?>
						</span>
					<?php endif; ?>
				</div>
				<div role="cell" data-label="<?php echo htmlspecialchars(Text::_('COM_FGEXTENSIONMANAGER_COL_INSTALLED_VERSION'), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $cellStyle; ?>><?php echo $item->installed_version ? htmlspecialchars($item->installed_version, ENT_QUOTES, 'UTF-8') : '&#8212;'; ?></div>
				<div role="cell" data-label="<?php echo htmlspecialchars(Text::_('COM_FGEXTENSIONMANAGER_COL_AVAILABLE_VERSION'), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $cellStyle; ?>><?php
					if (!$item->available_version)
					{
						echo '&#8212;';
					}
					elseif ($item->state === 'incompatible')
					{
						// Newest version in the repo, but not installable on this site.
						echo '<span class="text-muted" title="' . htmlspecialchars(Text::_('COM_FGEXTENSIONMANAGER_VERSION_NOT_INSTALLABLE'), ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($item->available_version, ENT_QUOTES, 'UTF-8') . '</span>';
					}
					else
					{
						echo htmlspecialchars($item->available_version, ENT_QUOTES, 'UTF-8');
					}
					?></div>
				<div role="cell" class="text-end" data-row-end data-label="<?php echo htmlspecialchars(Text::_('COM_FGEXTENSIONMANAGER_COL_ACTIONS'), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $cellStyle; ?>>
					<div>
						<?php if ($canManage && $item->state === 'not_installed') : ?>
							<button type="submit" name="task" value="extensions.install" formaction="<?php echo Route::_('index.php?option=com_fgextensionmanager&task=extensions.install&key=' . urlencode($item->key)); ?>" class="btn btn-success btn-sm">
								<?php echo Text::_('COM_FGEXTENSIONMANAGER_BUTTON_INSTALL'); ?>
							</button>
						<?php elseif ($canManage && $item->state === 'update_available') : ?>
							<button type="submit" name="task" value="extensions.update" formaction="<?php echo Route::_('index.php?option=com_fgextensionmanager&task=extensions.update&key=' . urlencode($item->key)); ?>" class="btn btn-warning btn-sm">
								<?php echo Text::_('COM_FGEXTENSIONMANAGER_BUTTON_UPDATE'); ?>
							</button>
						<?php endif; ?>

						<?php if ($canManage && !empty($item->manage_url)) : ?>
							<a href="<?php echo Route::_($item->manage_url); ?>" class="btn btn-dark btn-sm">
								<?php echo Text::_('COM_FGEXTENSIONMANAGER_BUTTON_SETTINGS'); ?>
							</a>
						<?php endif; ?>

						<?php if ($canDelete && in_array($item->state, ['installed', 'update_available'], true)) : ?>
							<?php
							$uninstallConfirmKey = $item->type === 'package'
								? 'COM_FGEXTENSIONMANAGER_UNINSTALL_CONFIRM_PACKAGE'
								: 'COM_FGEXTENSIONMANAGER_UNINSTALL_CONFIRM';
							?>
							<button
								type="submit"
								name="task"
								value="extensions.uninstall"
								formaction="<?php echo Route::_('index.php?option=com_fgextensionmanager&task=extensions.uninstall&key=' . urlencode($item->key)); ?>"
								class="btn btn-danger btn-sm"
								data-fgem-confirm="<?php echo htmlspecialchars(Text::sprintf($uninstallConfirmKey, $item->name ?? $item->label), ENT_QUOTES, 'UTF-8'); ?>"
							>
								<?php echo Text::_('COM_FGEXTENSIONMANAGER_BUTTON_UNINSTALL'); ?>
							</button>
						<?php endif; ?>
					</div>

					<?php if (!empty($item->changelog_preview)) : ?>
						<button
							type="button"
							class="btn btn-link btn-sm p-0"
							data-bs-toggle="collapse"
							data-bs-target="#fgem-changelog-<?php echo (int) $i; ?>"
							aria-expanded="false"
							aria-controls="fgem-changelog-<?php echo (int) $i; ?>"
						>
							<?php echo Text::_('COM_FGEXTENSIONMANAGER_LINK_CHANGELOG'); ?>
						</button>
					<?php elseif (!empty($item->changelog_url)) : ?>
						<a
							href="<?php echo htmlspecialchars($item->changelog_url, ENT_QUOTES, 'UTF-8'); ?>"
							target="_blank"
							rel="noopener noreferrer"
							class="btn btn-link btn-sm p-0"
						>
							<?php echo Text::_('COM_FGEXTENSIONMANAGER_LINK_CHANGELOG'); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
			<?php if (!empty($item->changelog_preview)) : ?>
				<div role="row" class="fgem-detail-row">
					<div role="cell" style="grid-column: 1 / -1;" class="p-0">
						<div class="collapse" id="fgem-changelog-<?php echo (int) $i; ?>">
							<div class="p-3 bg-light fgem-changelog-body">
								<div class="small" style="white-space: pre-wrap; overflow-wrap: break-word;"><?php echo htmlspecialchars($item->changelog_preview, ENT_QUOTES, 'UTF-8'); ?></div>
								<a href="<?php echo htmlspecialchars($item->changelog_full_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="small">
									<?php echo Text::_('COM_FGEXTENSIONMANAGER_LINK_FULL_CHANGELOG'); ?>
								</a>
							</div>
						</div>
					</div>
				</div>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
	<div id="fgem-no-results" class="py-4 text-center text-muted" hidden>
		<?php echo Text::_('COM_FGEXTENSIONMANAGER_FILTER_NO_RESULTS'); ?>
		<button type="button" class="btn btn-link btn-sm" id="fgem-filter-clear"><?php echo Text::_('COM_FGEXTENSIONMANAGER_FILTER_CLEAR'); ?></button>
	</div>
	</div>
	<div id="fgem-filter-status" class="visually-hidden" role="status" aria-live="polite"></div>

	<?php endif; ?>

	<input type="hidden" name="task" id="fgem-task-field" value="" disabled>
	<input type="hidden" name="option" value="com_fgextensionmanager">
	<input type="hidden" name="view" value="extensions">
	<?php echo HTMLHelper::_('form.token'); ?>
</form>

