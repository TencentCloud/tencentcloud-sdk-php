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
namespace TencentCloud\Adp\V20260520\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 安全输入项目
 *
 * @method string getKey() 获取<p>安全输入项Key</p>
 * @method void setKey(string $Key) 设置<p>安全输入项Key</p>
 * @method string getLabel() 获取<p>安全输入项显示名称</p>
 * @method void setLabel(string $Label) 设置<p>安全输入项显示名称</p>
 * @method string getDescription() 获取<p>安全输入项描述</p>
 * @method void setDescription(string $Description) 设置<p>安全输入项描述</p>
 * @method string getValue() 获取<p>安全输入项值</p>
 * @method void setValue(string $Value) 设置<p>安全输入项值</p>
 * @method boolean getIsRequired() 获取<p>是否必填</p>
 * @method void setIsRequired(boolean $IsRequired) 设置<p>是否必填</p>
 */
class ConversationSecureInputItem extends AbstractModel
{
    /**
     * @var string <p>安全输入项Key</p>
     */
    public $Key;

    /**
     * @var string <p>安全输入项显示名称</p>
     */
    public $Label;

    /**
     * @var string <p>安全输入项描述</p>
     */
    public $Description;

    /**
     * @var string <p>安全输入项值</p>
     */
    public $Value;

    /**
     * @var boolean <p>是否必填</p>
     */
    public $IsRequired;

    /**
     * @param string $Key <p>安全输入项Key</p>
     * @param string $Label <p>安全输入项显示名称</p>
     * @param string $Description <p>安全输入项描述</p>
     * @param string $Value <p>安全输入项值</p>
     * @param boolean $IsRequired <p>是否必填</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("IsRequired",$param) and $param["IsRequired"] !== null) {
            $this->IsRequired = $param["IsRequired"];
        }
    }
}
