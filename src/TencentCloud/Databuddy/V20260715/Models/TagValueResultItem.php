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
 * GetTags 出参中标签值结果项
 *
 * @method string getTagValueId() 获取标签值ID；对应 ListTags 返回的 Items[].TagValues[].TagValueId
 * @method void setTagValueId(string $TagValueId) 设置标签值ID；对应 ListTags 返回的 Items[].TagValues[].TagValueId
 * @method string getTagValue() 获取标签值内容；对应 ListTags 返回的 Items[].TagValues[].TagValue
 * @method void setTagValue(string $TagValue) 设置标签值内容；对应 ListTags 返回的 Items[].TagValues[].TagValue
 */
class TagValueResultItem extends AbstractModel
{
    /**
     * @var string 标签值ID；对应 ListTags 返回的 Items[].TagValues[].TagValueId
     */
    public $TagValueId;

    /**
     * @var string 标签值内容；对应 ListTags 返回的 Items[].TagValues[].TagValue
     */
    public $TagValue;

    /**
     * @param string $TagValueId 标签值ID；对应 ListTags 返回的 Items[].TagValues[].TagValueId
     * @param string $TagValue 标签值内容；对应 ListTags 返回的 Items[].TagValues[].TagValue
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
        if (array_key_exists("TagValueId",$param) and $param["TagValueId"] !== null) {
            $this->TagValueId = $param["TagValueId"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }
    }
}
