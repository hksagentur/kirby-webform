<?php

namespace Webform\Form\Components\Concerns;

use Closure;
use UnexpectedValueException;
use Webform\Action\Action;
use Webform\Cms\Contracts\HasAction as HasActionContract;
use Webform\Form\FormSubmission;

trait HasAction
{
    protected Closure|Action|null $action = null;

    public function hasAction(): bool
    {
        return $this->action !== null;
    }

    public function getAction(): Closure|Action|null
    {
        return $this->action;
    }

    public function action(Closure|Action|null $action): static
    {
        $this->action = $action;

        return $this;
    }

    public function actionFromContext(string $key): static
    {
        return $this->action(static function (FormSubmission $submission) use ($key) {
            $model = $submission->getForm()?->getContext()->get($key);

            if (! ($model instanceof HasActionContract)) {
                throw new UnexpectedValueException(sprintf(
                    'The action provider "%s" must implement %s.',
                    $key,
                    HasActionContract::class,
                ));
            }

            return $model->action()->execute($submission);
        });
    }

    public function actionFromPage(): static
    {
        return $this->actionFromContext('page');
    }

    public function actionFromBlock(): static
    {
        return $this->actionFromContext('block');
    }
}
