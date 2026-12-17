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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 多模态模型计费目录查询结果。
 *
 * @method array getItems() 获取分页后的可用目录列表。
 * @method void setItems(array $Items) 设置分页后的可用目录列表。
 * @method integer getTotalCount() 获取分页前目录总数。
 * @method void setTotalCount(integer $TotalCount) 设置分页前目录总数。
 */
class AIGWLLMModelBillingCatalogsResult extends AbstractModel
{
    /**
     * @var array 分页后的可用目录列表。
     */
    public $Items;

    /**
     * @var integer 分页前目录总数。
     */
    public $TotalCount;

    /**
     * @param array $Items 分页后的可用目录列表。
     * @param integer $TotalCount 分页前目录总数。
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
        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new AIGWLLMModelBillingCatalog();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }
    }
}
