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
 * ListTags出参中标签值条目
 *
 * @method string getTagValueId() 获取标签值主键ID
 * @method void setTagValueId(string $TagValueId) 设置标签值主键ID
 * @method string getTagId() 获取所属标签ID
 * @method void setTagId(string $TagId) 设置所属标签ID
 * @method string getTagValue() 获取标签值内容
 * @method void setTagValue(string $TagValue) 设置标签值内容
 * @method integer getWeight() 获取标签值权重，正整数；值越小排序越靠前，默认为1
 * @method void setWeight(integer $Weight) 设置标签值权重，正整数；值越小排序越靠前，默认为1
 * @method string getCreateUserUin() 获取创建人腾讯云子账号UIN
 * @method void setCreateUserUin(string $CreateUserUin) 设置创建人腾讯云子账号UIN
 * @method string getUpdateUserUin() 获取最后修改人腾讯云子账号UIN
 * @method void setUpdateUserUin(string $UpdateUserUin) 设置最后修改人腾讯云子账号UIN
 * @method string getCreateTime() 获取创建时间（毫秒时间戳）
 * @method void setCreateTime(string $CreateTime) 设置创建时间（毫秒时间戳）
 * @method string getModifyTime() 获取更新时间（毫秒时间戳）
 * @method void setModifyTime(string $ModifyTime) 设置更新时间（毫秒时间戳）
 */
class TagValueItem extends AbstractModel
{
    /**
     * @var string 标签值主键ID
     */
    public $TagValueId;

    /**
     * @var string 所属标签ID
     */
    public $TagId;

    /**
     * @var string 标签值内容
     */
    public $TagValue;

    /**
     * @var integer 标签值权重，正整数；值越小排序越靠前，默认为1
     */
    public $Weight;

    /**
     * @var string 创建人腾讯云子账号UIN
     */
    public $CreateUserUin;

    /**
     * @var string 最后修改人腾讯云子账号UIN
     */
    public $UpdateUserUin;

    /**
     * @var string 创建时间（毫秒时间戳）
     */
    public $CreateTime;

    /**
     * @var string 更新时间（毫秒时间戳）
     */
    public $ModifyTime;

    /**
     * @param string $TagValueId 标签值主键ID
     * @param string $TagId 所属标签ID
     * @param string $TagValue 标签值内容
     * @param integer $Weight 标签值权重，正整数；值越小排序越靠前，默认为1
     * @param string $CreateUserUin 创建人腾讯云子账号UIN
     * @param string $UpdateUserUin 最后修改人腾讯云子账号UIN
     * @param string $CreateTime 创建时间（毫秒时间戳）
     * @param string $ModifyTime 更新时间（毫秒时间戳）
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

        if (array_key_exists("TagId",$param) and $param["TagId"] !== null) {
            $this->TagId = $param["TagId"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }

        if (array_key_exists("Weight",$param) and $param["Weight"] !== null) {
            $this->Weight = $param["Weight"];
        }

        if (array_key_exists("CreateUserUin",$param) and $param["CreateUserUin"] !== null) {
            $this->CreateUserUin = $param["CreateUserUin"];
        }

        if (array_key_exists("UpdateUserUin",$param) and $param["UpdateUserUin"] !== null) {
            $this->UpdateUserUin = $param["UpdateUserUin"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }
    }
}
