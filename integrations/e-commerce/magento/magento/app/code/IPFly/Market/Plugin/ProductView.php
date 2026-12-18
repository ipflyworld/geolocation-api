<?php
namespace IPFly\Market\Plugin;

use Magento\Catalog\Controller\Product\View;
use Magento\Framework\Controller\ResultFactory;

class ProductView
{
    public function __construct(private ResultFactory $factory) {}

    public function aroundExecute(View $subject, callable $proceed)
    {
        $store = require dirname(__DIR__).'/store.php';
        $id = (int)$subject->getRequest()->getParam('id');
        if (!$id || !$store->page() || !getenv('IPFLY_ROUTES')) return $proceed();
        $target = $store->destination($id, null, true);
        if ($target === '403') {
            $result = $this->factory->create(ResultFactory::TYPE_RAW);
            $result->setHttpResponseCode(403);
            $result->setHeader('Content-Type','text/plain; charset=utf-8',true);
            $result->setContents('This product is unavailable in your region.');
        } elseif ($target && !isset($_COOKIE['ipfly_route'])
            && rtrim($target,'/') !== rtrim(explode('?',$_SERVER['REQUEST_URI'] ?? '/',2)[0],'/')) {
            setcookie('ipfly_route','1',['expires'=>time()+30,'path'=>'/','httponly'=>true,'samesite'=>'Lax']);
            $result = $this->factory->create(ResultFactory::TYPE_REDIRECT);
            $result->setUrl($target);
            $result->setHttpResponseCode(302);
        } else {
            return $proceed();
        }
        $result->setHeader('Cache-Control','private, no-store',true);
        return $result;
    }
}
