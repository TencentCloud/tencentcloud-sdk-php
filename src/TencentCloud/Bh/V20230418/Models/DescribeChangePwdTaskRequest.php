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
namespace TencentCloud\Bh\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeChangePwdTask请求参数结构体
 *
 * @method array getFilters() 获取<p>过滤数组。过滤数组。Name支持以下值: OperationId 任务ID TaskName 任务名</p>
 * @method void setFilters(array $Filters) 设置<p>过滤数组。过滤数组。Name支持以下值: OperationId 任务ID TaskName 任务名</p>
 * @method string getDepartmentId() 获取<p>所属部门ID</p>
 * @method void setDepartmentId(string $DepartmentId) 设置<p>所属部门ID</p>
 * @method integer getOffset() 获取<p>分页偏移量，默认0</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移量，默认0</p>
 * @method integer getLimit() 获取<p>每页条目数量，默认20</p>
 * @method void setLimit(integer $Limit) 设置<p>每页条目数量，默认20</p>
 * @method string getClientPublicKey() 获取<p>加密公钥</p><p>参数格式：SM2非压缩公钥</p><p>入参限制：130位HEX字符</p><p>传递此公钥时，会使用此公钥加密响应中的敏感信息，否则会使用默认加密策略加密。</p>
 * @method void setClientPublicKey(string $ClientPublicKey) 设置<p>加密公钥</p><p>参数格式：SM2非压缩公钥</p><p>入参限制：130位HEX字符</p><p>传递此公钥时，会使用此公钥加密响应中的敏感信息，否则会使用默认加密策略加密。</p>
 */
class DescribeChangePwdTaskRequest extends AbstractModel
{
    /**
     * @var array <p>过滤数组。过滤数组。Name支持以下值: OperationId 任务ID TaskName 任务名</p>
     */
    public $Filters;

    /**
     * @var string <p>所属部门ID</p>
     */
    public $DepartmentId;

    /**
     * @var integer <p>分页偏移量，默认0</p>
     */
    public $Offset;

    /**
     * @var integer <p>每页条目数量，默认20</p>
     */
    public $Limit;

    /**
     * @var string <p>加密公钥</p><p>参数格式：SM2非压缩公钥</p><p>入参限制：130位HEX字符</p><p>传递此公钥时，会使用此公钥加密响应中的敏感信息，否则会使用默认加密策略加密。</p>
     */
    public $ClientPublicKey;

    /**
     * @param array $Filters <p>过滤数组。过滤数组。Name支持以下值: OperationId 任务ID TaskName 任务名</p>
     * @param string $DepartmentId <p>所属部门ID</p>
     * @param integer $Offset <p>分页偏移量，默认0</p>
     * @param integer $Limit <p>每页条目数量，默认20</p>
     * @param string $ClientPublicKey <p>加密公钥</p><p>参数格式：SM2非压缩公钥</p><p>入参限制：130位HEX字符</p><p>传递此公钥时，会使用此公钥加密响应中的敏感信息，否则会使用默认加密策略加密。</p>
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
        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("DepartmentId",$param) and $param["DepartmentId"] !== null) {
            $this->DepartmentId = $param["DepartmentId"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("ClientPublicKey",$param) and $param["ClientPublicKey"] !== null) {
            $this->ClientPublicKey = $param["ClientPublicKey"];
        }
    }
}
