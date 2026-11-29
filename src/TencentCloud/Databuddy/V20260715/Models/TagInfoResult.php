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
 * GetTags 出参中标签信息结果
 *
 * @method string getTagId() 获取标签ID；对应 ListTags 返回的 Items[].TagId
 * @method void setTagId(string $TagId) 设置标签ID；对应 ListTags 返回的 Items[].TagId
 * @method string getTagName() 获取标签名称；对应 ListTags 返回的 Items[].TagName
 * @method void setTagName(string $TagName) 设置标签名称；对应 ListTags 返回的 Items[].TagName
 * @method array getTagValues() 获取该标签下的标签值结果列表；请求时传了 TagValueIds 则仅返回对应值，未传则返回空列表
 * @method void setTagValues(array $TagValues) 设置该标签下的标签值结果列表；请求时传了 TagValueIds 则仅返回对应值，未传则返回空列表
 */
class TagInfoResult extends AbstractModel
{
    /**
     * @var string 标签ID；对应 ListTags 返回的 Items[].TagId
     */
    public $TagId;

    /**
     * @var string 标签名称；对应 ListTags 返回的 Items[].TagName
     */
    public $TagName;

    /**
     * @var array 该标签下的标签值结果列表；请求时传了 TagValueIds 则仅返回对应值，未传则返回空列表
     */
    public $TagValues;

    /**
     * @param string $TagId 标签ID；对应 ListTags 返回的 Items[].TagId
     * @param string $TagName 标签名称；对应 ListTags 返回的 Items[].TagName
     * @param array $TagValues 该标签下的标签值结果列表；请求时传了 TagValueIds 则仅返回对应值，未传则返回空列表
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

        if (array_key_exists("TagName",$param) and $param["TagName"] !== null) {
            $this->TagName = $param["TagName"];
        }

        if (array_key_exists("TagValues",$param) and $param["TagValues"] !== null) {
            $this->TagValues = [];
            foreach ($param["TagValues"] as $key => $value){
                $obj = new TagValueResultItem();
                $obj->deserialize($value);
                array_push($this->TagValues, $obj);
            }
        }
    }
}
