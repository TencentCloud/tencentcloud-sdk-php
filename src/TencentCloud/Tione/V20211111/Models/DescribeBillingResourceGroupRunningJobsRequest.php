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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeBillingResourceGroupRunningJobs请求参数结构体
 *
 * @method string getResourceGroupId() 获取<p>资源组id</p>
 * @method void setResourceGroupId(string $ResourceGroupId) 设置<p>资源组id</p>
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method array getFilters() 获取<p>过滤条件。ResourceInstanceId: 资源组节点ID，TaskType: 任务类型，TaskId: 任务 ID，TaskName: 任务名称，JobStatus: 任务状态</p>
 * @method void setFilters(array $Filters) 设置<p>过滤条件。ResourceInstanceId: 资源组节点ID，TaskType: 任务类型，TaskId: 任务 ID，TaskName: 任务名称，JobStatus: 任务状态</p>
 * @method integer getOffset() 获取<p>偏移量</p>
 * @method void setOffset(integer $Offset) 设置<p>偏移量</p>
 * @method integer getLimit() 获取<p>数据条数</p>
 * @method void setLimit(integer $Limit) 设置<p>数据条数</p>
 * @method string getOrder() 获取<p>排序方向，ASC|DESC</p>
 * @method void setOrder(string $Order) 设置<p>排序方向，ASC|DESC</p>
 * @method string getOrderField() 获取<p>排序字段</p>
 * @method void setOrderField(string $OrderField) 设置<p>排序字段</p>
 */
class DescribeBillingResourceGroupRunningJobsRequest extends AbstractModel
{
    /**
     * @var string <p>资源组id</p>
     */
    public $ResourceGroupId;

    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var array <p>过滤条件。ResourceInstanceId: 资源组节点ID，TaskType: 任务类型，TaskId: 任务 ID，TaskName: 任务名称，JobStatus: 任务状态</p>
     */
    public $Filters;

    /**
     * @var integer <p>偏移量</p>
     */
    public $Offset;

    /**
     * @var integer <p>数据条数</p>
     */
    public $Limit;

    /**
     * @var string <p>排序方向，ASC|DESC</p>
     */
    public $Order;

    /**
     * @var string <p>排序字段</p>
     */
    public $OrderField;

    /**
     * @param string $ResourceGroupId <p>资源组id</p>
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param array $Filters <p>过滤条件。ResourceInstanceId: 资源组节点ID，TaskType: 任务类型，TaskId: 任务 ID，TaskName: 任务名称，JobStatus: 任务状态</p>
     * @param integer $Offset <p>偏移量</p>
     * @param integer $Limit <p>数据条数</p>
     * @param string $Order <p>排序方向，ASC|DESC</p>
     * @param string $OrderField <p>排序字段</p>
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
        if (array_key_exists("ResourceGroupId",$param) and $param["ResourceGroupId"] !== null) {
            $this->ResourceGroupId = $param["ResourceGroupId"];
        }

        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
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

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("OrderField",$param) and $param["OrderField"] !== null) {
            $this->OrderField = $param["OrderField"];
        }
    }
}
