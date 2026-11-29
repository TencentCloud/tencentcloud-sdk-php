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
 * 创建标签单条结果
 *
 * @method string getTagName() 获取标签名称（回填请求入参 Tags[].Name）
 * @method void setTagName(string $TagName) 设置标签名称（回填请求入参 Tags[].Name）
 * @method string getTagId() 获取标签 ID；Result=1 时非 0，Result=2 时为 0
 * @method void setTagId(string $TagId) 设置标签 ID；Result=1 时非 0，Result=2 时为 0
 * @method integer getResult() 获取处理结果状态码；1-成功（含同名复用），2-失败
 * @method void setResult(integer $Result) 设置处理结果状态码；1-成功（含同名复用），2-失败
 * @method boolean getIsNewAdd() 获取是否本次新增；true-本次新建，false-同名已存在复用
 * @method void setIsNewAdd(boolean $IsNewAdd) 设置是否本次新增；true-本次新建，false-同名已存在复用
 * @method string getErrorCode() 获取失败错误码（Result=2 时非空）
 * @method void setErrorCode(string $ErrorCode) 设置失败错误码（Result=2 时非空）
 * @method string getErrorMessage() 获取失败错误文案（Result=2 时非空）
 * @method void setErrorMessage(string $ErrorMessage) 设置失败错误文案（Result=2 时非空）
 * @method array getTagValues() 获取该标签下的标签值创建结果（顺序与请求 Tags[i].TagValues[] 对应）
 * @method void setTagValues(array $TagValues) 设置该标签下的标签值创建结果（顺序与请求 Tags[i].TagValues[] 对应）
 */
class CreateTagResultItem extends AbstractModel
{
    /**
     * @var string 标签名称（回填请求入参 Tags[].Name）
     */
    public $TagName;

    /**
     * @var string 标签 ID；Result=1 时非 0，Result=2 时为 0
     */
    public $TagId;

    /**
     * @var integer 处理结果状态码；1-成功（含同名复用），2-失败
     */
    public $Result;

    /**
     * @var boolean 是否本次新增；true-本次新建，false-同名已存在复用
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
     * @var array 该标签下的标签值创建结果（顺序与请求 Tags[i].TagValues[] 对应）
     */
    public $TagValues;

    /**
     * @param string $TagName 标签名称（回填请求入参 Tags[].Name）
     * @param string $TagId 标签 ID；Result=1 时非 0，Result=2 时为 0
     * @param integer $Result 处理结果状态码；1-成功（含同名复用），2-失败
     * @param boolean $IsNewAdd 是否本次新增；true-本次新建，false-同名已存在复用
     * @param string $ErrorCode 失败错误码（Result=2 时非空）
     * @param string $ErrorMessage 失败错误文案（Result=2 时非空）
     * @param array $TagValues 该标签下的标签值创建结果（顺序与请求 Tags[i].TagValues[] 对应）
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
        if (array_key_exists("TagName",$param) and $param["TagName"] !== null) {
            $this->TagName = $param["TagName"];
        }

        if (array_key_exists("TagId",$param) and $param["TagId"] !== null) {
            $this->TagId = $param["TagId"];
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

        if (array_key_exists("TagValues",$param) and $param["TagValues"] !== null) {
            $this->TagValues = [];
            foreach ($param["TagValues"] as $key => $value){
                $obj = new CreateTagValueResultItem();
                $obj->deserialize($value);
                array_push($this->TagValues, $obj);
            }
        }
    }
}
