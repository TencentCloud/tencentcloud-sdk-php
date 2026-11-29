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
 * 字段级标签打标项
 *
 * @method integer getTagId() 获取标签ID；特殊值：-1表示清除标记，服务端清除该FieldName下所有字段标签
 * @method void setTagId(integer $TagId) 设置标签ID；特殊值：-1表示清除标记，服务端清除该FieldName下所有字段标签
 * @method string getTagName() 获取标签名称
 * @method void setTagName(string $TagName) 设置标签名称
 * @method integer getType() 获取标签类型；枚举值：1-治理标签，2-自定义标签，3-属性标签，4-脱敏标签
 * @method void setType(integer $Type) 设置标签类型；枚举值：1-治理标签，2-自定义标签，3-属性标签，4-脱敏标签
 * @method string getFieldName() 获取字段名称
 * @method void setFieldName(string $FieldName) 设置字段名称
 * @method string getFieldType() 获取字段类型，如string、int等
 * @method void setFieldType(string $FieldType) 设置字段类型，如string、int等
 * @method integer getTagValueId() 获取标签值ID；属性标签可为0
 * @method void setTagValueId(integer $TagValueId) 设置标签值ID；属性标签可为0
 * @method string getTagValue() 获取标签值；非脱敏标签必填
 * @method void setTagValue(string $TagValue) 设置标签值；非脱敏标签必填
 */
class AssetFieldTagInfo extends AbstractModel
{
    /**
     * @var integer 标签ID；特殊值：-1表示清除标记，服务端清除该FieldName下所有字段标签
     */
    public $TagId;

    /**
     * @var string 标签名称
     */
    public $TagName;

    /**
     * @var integer 标签类型；枚举值：1-治理标签，2-自定义标签，3-属性标签，4-脱敏标签
     */
    public $Type;

    /**
     * @var string 字段名称
     */
    public $FieldName;

    /**
     * @var string 字段类型，如string、int等
     */
    public $FieldType;

    /**
     * @var integer 标签值ID；属性标签可为0
     */
    public $TagValueId;

    /**
     * @var string 标签值；非脱敏标签必填
     */
    public $TagValue;

    /**
     * @param integer $TagId 标签ID；特殊值：-1表示清除标记，服务端清除该FieldName下所有字段标签
     * @param string $TagName 标签名称
     * @param integer $Type 标签类型；枚举值：1-治理标签，2-自定义标签，3-属性标签，4-脱敏标签
     * @param string $FieldName 字段名称
     * @param string $FieldType 字段类型，如string、int等
     * @param integer $TagValueId 标签值ID；属性标签可为0
     * @param string $TagValue 标签值；非脱敏标签必填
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

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("FieldName",$param) and $param["FieldName"] !== null) {
            $this->FieldName = $param["FieldName"];
        }

        if (array_key_exists("FieldType",$param) and $param["FieldType"] !== null) {
            $this->FieldType = $param["FieldType"];
        }

        if (array_key_exists("TagValueId",$param) and $param["TagValueId"] !== null) {
            $this->TagValueId = $param["TagValueId"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }
    }
}
