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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 标签和值的查询项，GetTags 接口 QueryItems 列表的元素（仅入参）
 *
 * @method string getTagId() 获取标签ID（必填）；来源：ListTags 返回的 Items[].TagId
 * @method void setTagId(string $TagId) 设置标签ID（必填）；来源：ListTags 返回的 Items[].TagId
 * @method array getTagValueIds() 获取该标签下要查询的标签值ID列表（可选，不传则返回 TagValues 为空列表）；来源：ListTags 返回的 Items[].TagValues[].TagValueId
 * @method void setTagValueIds(array $TagValueIds) 设置该标签下要查询的标签值ID列表（可选，不传则返回 TagValues 为空列表）；来源：ListTags 返回的 Items[].TagValues[].TagValueId
 */
class TagValueQueryItem extends AbstractModel
{
    /**
     * @var string 标签ID（必填）；来源：ListTags 返回的 Items[].TagId
     */
    public $TagId;

    /**
     * @var array 该标签下要查询的标签值ID列表（可选，不传则返回 TagValues 为空列表）；来源：ListTags 返回的 Items[].TagValues[].TagValueId
     */
    public $TagValueIds;

    /**
     * @param string $TagId 标签ID（必填）；来源：ListTags 返回的 Items[].TagId
     * @param array $TagValueIds 该标签下要查询的标签值ID列表（可选，不传则返回 TagValues 为空列表）；来源：ListTags 返回的 Items[].TagValues[].TagValueId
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
        if (array_key_exists("TagId",$param) and $param["TagId"] !== null) {
            $this->TagId = $param["TagId"];
        }

        if (array_key_exists("TagValueIds",$param) and $param["TagValueIds"] !== null) {
            $this->TagValueIds = $param["TagValueIds"];
        }
    }
}
