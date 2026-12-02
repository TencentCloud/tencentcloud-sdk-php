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
 * YAML操作详情
 *
 * @method string getName() 获取名称
 * @method void setName(string $Name) 设置名称
 * @method string getItemType() 获取类型
 * @method void setItemType(string $ItemType) 设置类型
 * @method string getOperationType() 获取操作
 * @method void setOperationType(string $OperationType) 设置操作
 * @method boolean getSuccess() 获取成功
 * @method void setSuccess(boolean $Success) 设置成功
 * @method string getErrorMessage() 获取错误
 * @method void setErrorMessage(string $ErrorMessage) 设置错误
 * @method string getId() 获取ID
 * @method void setId(string $Id) 设置ID
 */
class YamlDetail extends AbstractModel
{
    /**
     * @var string 名称
     */
    public $Name;

    /**
     * @var string 类型
     */
    public $ItemType;

    /**
     * @var string 操作
     */
    public $OperationType;

    /**
     * @var boolean 成功
     */
    public $Success;

    /**
     * @var string 错误
     */
    public $ErrorMessage;

    /**
     * @var string ID
     */
    public $Id;

    /**
     * @param string $Name 名称
     * @param string $ItemType 类型
     * @param string $OperationType 操作
     * @param boolean $Success 成功
     * @param string $ErrorMessage 错误
     * @param string $Id ID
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ItemType",$param) and $param["ItemType"] !== null) {
            $this->ItemType = $param["ItemType"];
        }

        if (array_key_exists("OperationType",$param) and $param["OperationType"] !== null) {
            $this->OperationType = $param["OperationType"];
        }

        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }
    }
}
