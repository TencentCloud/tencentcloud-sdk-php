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
 * 创建标签值单条结果
 *
 * @method string getTagValue() 获取标签值内容（回填请求入参 TagValues[].TagValue）
 * @method void setTagValue(string $TagValue) 设置标签值内容（回填请求入参 TagValues[].TagValue）
 * @method string getTagValueId() 获取标签值 ID；Result=1 时非 0，Result=2 时为 0
 * @method void setTagValueId(string $TagValueId) 设置标签值 ID；Result=1 时非 0，Result=2 时为 0
 * @method integer getResult() 获取处理结果状态码；1-成功，2-失败
 * @method void setResult(integer $Result) 设置处理结果状态码；1-成功，2-失败
 * @method boolean getIsNewAdd() 获取是否本次新增；true-本次新建，false-已存在复用
 * @method void setIsNewAdd(boolean $IsNewAdd) 设置是否本次新增；true-本次新建，false-已存在复用
 * @method string getErrorCode() 获取失败错误码（Result=2 时非空）
 * @method void setErrorCode(string $ErrorCode) 设置失败错误码（Result=2 时非空）
 * @method string getErrorMessage() 获取失败错误文案（Result=2 时非空）
 * @method void setErrorMessage(string $ErrorMessage) 设置失败错误文案（Result=2 时非空）
 */
class CreateTagValueResultItem extends AbstractModel
{
    /**
     * @var string 标签值内容（回填请求入参 TagValues[].TagValue）
     */
    public $TagValue;

    /**
     * @var string 标签值 ID；Result=1 时非 0，Result=2 时为 0
     */
    public $TagValueId;

    /**
     * @var integer 处理结果状态码；1-成功，2-失败
     */
    public $Result;

    /**
     * @var boolean 是否本次新增；true-本次新建，false-已存在复用
     */
    public $IsNewAdd;

    /**
     * @var string 失败错误码（Result=2 时非空）
     */
    public $ErrorCode;

    /**
     * @var string 失败错误文案（Result=2 时非空）
     */
    public $ErrorMessage;

    /**
     * @param string $TagValue 标签值内容（回填请求入参 TagValues[].TagValue）
     * @param string $TagValueId 标签值 ID；Result=1 时非 0，Result=2 时为 0
     * @param integer $Result 处理结果状态码；1-成功，2-失败
     * @param boolean $IsNewAdd 是否本次新增；true-本次新建，false-已存在复用
     * @param string $ErrorCode 失败错误码（Result=2 时非空）
     * @param string $ErrorMessage 失败错误文案（Result=2 时非空）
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
        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }

        if (array_key_exists("TagValueId",$param) and $param["TagValueId"] !== null) {
            $this->TagValueId = $param["TagValueId"];
        }

        if (array_key_exists("Result",$param) and $param["Result"] !== null) {
            $this->Result = $param["Result"];
        }

        if (array_key_exists("IsNewAdd",$param) and $param["IsNewAdd"] !== null) {
            $this->IsNewAdd = $param["IsNewAdd"];
        }

        if (array_key_exists("ErrorCode",$param) and $param["ErrorCode"] !== null) {
            $this->ErrorCode = $param["ErrorCode"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }
    }
}
