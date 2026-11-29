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
 * 创建标签的单个结果（CreateTags 返回的 Tags[] 元素）
 *
 * @method string getTagId() 获取创建的标签ID
 * @method void setTagId(string $TagId) 设置创建的标签ID
 * @method array getTagValueIds() 获取该标签下创建的标签值ID列表
 * @method void setTagValueIds(array $TagValueIds) 设置该标签下创建的标签值ID列表
 */
class TagIdRelation extends AbstractModel
{
    /**
     * @var string 创建的标签ID
     */
    public $TagId;

    /**
     * @var array 该标签下创建的标签值ID列表
     */
    public $TagValueIds;

    /**
     * @param string $TagId 创建的标签ID
     * @param array $TagValueIds 该标签下创建的标签值ID列表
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
