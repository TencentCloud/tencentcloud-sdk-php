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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeInstanceAccounts请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method string getName() 获取<p>账号名筛选，精确匹配（引擎侧按 User 等值过滤），不传返回全部</p>
 * @method void setName(string $Name) 设置<p>账号名筛选，精确匹配（引擎侧按 User 等值过滤），不传返回全部</p>
 * @method integer getOffset() 获取<p>分页偏移量，从 0 开始，表示跳过前 N 条记录，默认 0</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移量，从 0 开始，表示跳过前 N 条记录，默认 0</p>
 * @method integer getLimit() 获取<p>单次返回的记录数，取值范围 1-100，默认 10，超出范围返回 InvalidParameterValue</p>
 * @method void setLimit(integer $Limit) 设置<p>单次返回的记录数，取值范围 1-100，默认 10，超出范围返回 InvalidParameterValue</p>
 */
class DescribeInstanceAccountsRequest extends AbstractModel
{
    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>账号名筛选，精确匹配（引擎侧按 User 等值过滤），不传返回全部</p>
     */
    public $Name;

    /**
     * @var integer <p>分页偏移量，从 0 开始，表示跳过前 N 条记录，默认 0</p>
     */
    public $Offset;

    /**
     * @var integer <p>单次返回的记录数，取值范围 1-100，默认 10，超出范围返回 InvalidParameterValue</p>
     */
    public $Limit;

    /**
     * @param string $InstanceId <p>实例ID</p>
     * @param string $Name <p>账号名筛选，精确匹配（引擎侧按 User 等值过滤），不传返回全部</p>
     * @param integer $Offset <p>分页偏移量，从 0 开始，表示跳过前 N 条记录，默认 0</p>
     * @param integer $Limit <p>单次返回的记录数，取值范围 1-100，默认 10，超出范围返回 InvalidParameterValue</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
