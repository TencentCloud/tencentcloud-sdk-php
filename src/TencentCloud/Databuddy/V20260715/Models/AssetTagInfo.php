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
 * 资产级标签信息
 *
 * @method string getTagId() 获取标签ID
 * @method void setTagId(string $TagId) 设置标签ID
 * @method string getTagName() 获取标签名称
 * @method void setTagName(string $TagName) 设置标签名称
 * @method string getTagValueId() 获取标签值ID，属性标签可为0；TagType=4时非必填
 * @method void setTagValueId(string $TagValueId) 设置标签值ID，属性标签可为0；TagType=4时非必填
 * @method string getTagValue() 获取标签值；TagType=4时非必填
 * @method void setTagValue(string $TagValue) 设置标签值；TagType=4时非必填
 * @method boolean getIsDeleted() 获取标签是否已被删除（true=已删除，前端可据此置灰展示）
 * @method void setIsDeleted(boolean $IsDeleted) 设置标签是否已被删除（true=已删除，前端可据此置灰展示）
 * @method integer getType() 获取标签类型；枚举值：1-治理标签，2-自定义标签，3-属性标签，4-脱敏标签
 * @method void setType(integer $Type) 设置标签类型；枚举值：1-治理标签，2-自定义标签，3-属性标签，4-脱敏标签
 */
class AssetTagInfo extends AbstractModel
{
    /**
     * @var string 标签ID
     */
    public $TagId;

    /**
     * @var string 标签名称
     */
    public $TagName;

    /**
     * @var string 标签值ID，属性标签可为0；TagType=4时非必填
     */
    public $TagValueId;

    /**
     * @var string 标签值；TagType=4时非必填
     */
    public $TagValue;

    /**
     * @var boolean 标签是否已被删除（true=已删除，前端可据此置灰展示）
     */
    public $IsDeleted;

    /**
     * @var integer 标签类型；枚举值：1-治理标签，2-自定义标签，3-属性标签，4-脱敏标签
     */
    public $Type;

    /**
     * @param string $TagId 标签ID
     * @param string $TagName 标签名称
     * @param string $TagValueId 标签值ID，属性标签可为0；TagType=4时非必填
     * @param string $TagValue 标签值；TagType=4时非必填
     * @param boolean $IsDeleted 标签是否已被删除（true=已删除，前端可据此置灰展示）
     * @param integer $Type 标签类型；枚举值：1-治理标签，2-自定义标签，3-属性标签，4-脱敏标签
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

        if (array_key_exists("TagValueId",$param) and $param["TagValueId"] !== null) {
            $this->TagValueId = $param["TagValueId"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }

        if (array_key_exists("IsDeleted",$param) and $param["IsDeleted"] !== null) {
            $this->IsDeleted = $param["IsDeleted"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
