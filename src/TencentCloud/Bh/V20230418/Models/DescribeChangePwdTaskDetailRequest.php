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
 * DescribeChangePwdTaskDetail请求参数结构体
 *
 * @method string getOperationId() 获取<p>改密任务Id</p>
 * @method void setOperationId(string $OperationId) 设置<p>改密任务Id</p>
 * @method string getDepartmentId() 获取<p>所属部门ID</p><p>若未开启部门管理，不用设置该字段。来源：API接口 DescribeDepartments 结果返回的部门ID</p>
 * @method void setDepartmentId(string $DepartmentId) 设置<p>所属部门ID</p><p>若未开启部门管理，不用设置该字段。来源：API接口 DescribeDepartments 结果返回的部门ID</p>
 * @method array getFilters() 获取<p>过滤数组，支持：InstanceId 资产ID，DeviceName 资产名称，Ip 内外IP，Account 资产账号，LastChangeStatus 上次改密状态。</p>
 * @method void setFilters(array $Filters) 设置<p>过滤数组，支持：InstanceId 资产ID，DeviceName 资产名称，Ip 内外IP，Account 资产账号，LastChangeStatus 上次改密状态。</p>
 * @method integer getOffset() 获取<p>分页偏移位置，默认0</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移位置，默认0</p>
 * @method integer getLimit() 获取<p>每页条目。默认20</p>
 * @method void setLimit(integer $Limit) 设置<p>每页条目。默认20</p>
 */
class DescribeChangePwdTaskDetailRequest extends AbstractModel
{
    /**
     * @var string <p>改密任务Id</p>
     */
    public $OperationId;

    /**
     * @var string <p>所属部门ID</p><p>若未开启部门管理，不用设置该字段。来源：API接口 DescribeDepartments 结果返回的部门ID</p>
     */
    public $DepartmentId;

    /**
     * @var array <p>过滤数组，支持：InstanceId 资产ID，DeviceName 资产名称，Ip 内外IP，Account 资产账号，LastChangeStatus 上次改密状态。</p>
     */
    public $Filters;

    /**
     * @var integer <p>分页偏移位置，默认0</p>
     */
    public $Offset;

    /**
     * @var integer <p>每页条目。默认20</p>
     */
    public $Limit;

    /**
     * @param string $OperationId <p>改密任务Id</p>
     * @param string $DepartmentId <p>所属部门ID</p><p>若未开启部门管理，不用设置该字段。来源：API接口 DescribeDepartments 结果返回的部门ID</p>
     * @param array $Filters <p>过滤数组，支持：InstanceId 资产ID，DeviceName 资产名称，Ip 内外IP，Account 资产账号，LastChangeStatus 上次改密状态。</p>
     * @param integer $Offset <p>分页偏移位置，默认0</p>
     * @param integer $Limit <p>每页条目。默认20</p>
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
        if (array_key_exists("OperationId",$param) and $param["OperationId"] !== null) {
            $this->OperationId = $param["OperationId"];
        }

        if (array_key_exists("DepartmentId",$param) and $param["DepartmentId"] !== null) {
            $this->DepartmentId = $param["DepartmentId"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
