<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Scf\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ListCustomDomains请求参数结构体
 *
 * @method integer getOffset() 获取<p>数据偏移量，取值为非负整数，默认值为 0。</p>
 * @method void setOffset(integer $Offset) 设置<p>数据偏移量，取值为非负整数，默认值为 0。</p>
 * @method integer getLimit() 获取<p>返回数据长度，取值为非负整数，默认值为 20。传入 0 时返回空列表，Total 仍返回符合查询条件的总数。</p>
 * @method void setLimit(integer $Limit) 设置<p>返回数据长度，取值为非负整数，默认值为 20。传入 0 时返回空列表，Total 仍返回符合查询条件的总数。</p>
 * @method string getOrderBy() 获取<p>取值范围：AddTime，ModTime， 默认AddTime</p>
 * @method void setOrderBy(string $OrderBy) 设置<p>取值范围：AddTime，ModTime， 默认AddTime</p>
 * @method string getOrder() 获取<p>取值范围：DESC, ASC 默认DESC</p>
 * @method void setOrder(string $Order) 设置<p>取值范围：DESC, ASC 默认DESC</p>
 * @method array getFilters() 获取<p>过滤条件</p>
 * @method void setFilters(array $Filters) 设置<p>过滤条件</p>
 */
class ListCustomDomainsRequest extends AbstractModel
{
    /**
     * @var integer <p>数据偏移量，取值为非负整数，默认值为 0。</p>
     */
    public $Offset;

    /**
     * @var integer <p>返回数据长度，取值为非负整数，默认值为 20。传入 0 时返回空列表，Total 仍返回符合查询条件的总数。</p>
     */
    public $Limit;

    /**
     * @var string <p>取值范围：AddTime，ModTime， 默认AddTime</p>
     */
    public $OrderBy;

    /**
     * @var string <p>取值范围：DESC, ASC 默认DESC</p>
     */
    public $Order;

    /**
     * @var array <p>过滤条件</p>
     */
    public $Filters;

    /**
     * @param integer $Offset <p>数据偏移量，取值为非负整数，默认值为 0。</p>
     * @param integer $Limit <p>返回数据长度，取值为非负整数，默认值为 20。传入 0 时返回空列表，Total 仍返回符合查询条件的总数。</p>
     * @param string $OrderBy <p>取值范围：AddTime，ModTime， 默认AddTime</p>
     * @param string $Order <p>取值范围：DESC, ASC 默认DESC</p>
     * @param array $Filters <p>过滤条件</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("OrderBy",$param) and $param["OrderBy"] !== null) {
            $this->OrderBy = $param["OrderBy"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }
    }
}
