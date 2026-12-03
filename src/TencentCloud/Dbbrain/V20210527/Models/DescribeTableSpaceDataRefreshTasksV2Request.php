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
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeTableSpaceDataRefreshTasksV2请求参数结构体
 *
 * @method string getProduct() 获取<p>服务产品类型，mysql, cynosdb, dcdb, mariadb, postgres, mongodb, tdstore, sqlserver</p>
 * @method void setProduct(string $Product) 设置<p>服务产品类型，mysql, cynosdb, dcdb, mariadb, postgres, mongodb, tdstore, sqlserver</p>
 * @method string getClusterId() 获取<p>集群 ID（dcdb 产品场景使用，与 InstanceId 二选一）。</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群 ID（dcdb 产品场景使用，与 InstanceId 二选一）。</p>
 * @method string getInstanceId() 获取<p>实例 ID，可选；为空时按用户维度查询。</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例 ID，可选；为空时按用户维度查询。</p>
 * @method array getAsyncRequestIds() 获取<p>AsyncRequestIds（字段详细说明待补充）</p>
 * @method void setAsyncRequestIds(array $AsyncRequestIds) 设置<p>AsyncRequestIds（字段详细说明待补充）</p>
 * @method array getTaskStatuses() 获取<p>TaskStatuses（字段详细说明待补充）</p>
 * @method void setTaskStatuses(array $TaskStatuses) 设置<p>TaskStatuses（字段详细说明待补充）</p>
 * @method string getStartTime() 获取<p>任务创建时间起始（含），格式 yyyy-MM-dd HH:mm:ss。</p>
 * @method void setStartTime(string $StartTime) 设置<p>任务创建时间起始（含），格式 yyyy-MM-dd HH:mm:ss。</p>
 * @method string getEndTime() 获取<p>任务创建时间结束（含），格式 yyyy-MM-dd HH:mm:ss。</p>
 * @method void setEndTime(string $EndTime) 设置<p>任务创建时间结束（含），格式 yyyy-MM-dd HH:mm:ss。</p>
 * @method string getOrderBy() 获取<p>默认 CreateTime。</p>
 * @method void setOrderBy(string $OrderBy) 设置<p>默认 CreateTime。</p>
 * @method string getOrderDirection() 获取<p>默认 DESC。</p>
 * @method void setOrderDirection(string $OrderDirection) 设置<p>默认 DESC。</p>
 * @method integer getOffset() 获取<p>查询开始位置（偏移量），默认 0。</p>
 * @method void setOffset(integer $Offset) 设置<p>查询开始位置（偏移量），默认 0。</p>
 * @method integer getLimit() 获取<p>列表查询数量，默认 10。</p>
 * @method void setLimit(integer $Limit) 设置<p>列表查询数量，默认 10。</p>
 */
class DescribeTableSpaceDataRefreshTasksV2Request extends AbstractModel
{
    /**
     * @var string <p>服务产品类型，mysql, cynosdb, dcdb, mariadb, postgres, mongodb, tdstore, sqlserver</p>
     */
    public $Product;

    /**
     * @var string <p>集群 ID（dcdb 产品场景使用，与 InstanceId 二选一）。</p>
     */
    public $ClusterId;

    /**
     * @var string <p>实例 ID，可选；为空时按用户维度查询。</p>
     */
    public $InstanceId;

    /**
     * @var array <p>AsyncRequestIds（字段详细说明待补充）</p>
     */
    public $AsyncRequestIds;

    /**
     * @var array <p>TaskStatuses（字段详细说明待补充）</p>
     */
    public $TaskStatuses;

    /**
     * @var string <p>任务创建时间起始（含），格式 yyyy-MM-dd HH:mm:ss。</p>
     */
    public $StartTime;

    /**
     * @var string <p>任务创建时间结束（含），格式 yyyy-MM-dd HH:mm:ss。</p>
     */
    public $EndTime;

    /**
     * @var string <p>默认 CreateTime。</p>
     */
    public $OrderBy;

    /**
     * @var string <p>默认 DESC。</p>
     */
    public $OrderDirection;

    /**
     * @var integer <p>查询开始位置（偏移量），默认 0。</p>
     */
    public $Offset;

    /**
     * @var integer <p>列表查询数量，默认 10。</p>
     */
    public $Limit;

    /**
     * @param string $Product <p>服务产品类型，mysql, cynosdb, dcdb, mariadb, postgres, mongodb, tdstore, sqlserver</p>
     * @param string $ClusterId <p>集群 ID（dcdb 产品场景使用，与 InstanceId 二选一）。</p>
     * @param string $InstanceId <p>实例 ID，可选；为空时按用户维度查询。</p>
     * @param array $AsyncRequestIds <p>AsyncRequestIds（字段详细说明待补充）</p>
     * @param array $TaskStatuses <p>TaskStatuses（字段详细说明待补充）</p>
     * @param string $StartTime <p>任务创建时间起始（含），格式 yyyy-MM-dd HH:mm:ss。</p>
     * @param string $EndTime <p>任务创建时间结束（含），格式 yyyy-MM-dd HH:mm:ss。</p>
     * @param string $OrderBy <p>默认 CreateTime。</p>
     * @param string $OrderDirection <p>默认 DESC。</p>
     * @param integer $Offset <p>查询开始位置（偏移量），默认 0。</p>
     * @param integer $Limit <p>列表查询数量，默认 10。</p>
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
        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("AsyncRequestIds",$param) and $param["AsyncRequestIds"] !== null) {
            $this->AsyncRequestIds = $param["AsyncRequestIds"];
        }

        if (array_key_exists("TaskStatuses",$param) and $param["TaskStatuses"] !== null) {
            $this->TaskStatuses = $param["TaskStatuses"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("OrderBy",$param) and $param["OrderBy"] !== null) {
            $this->OrderBy = $param["OrderBy"];
        }

        if (array_key_exists("OrderDirection",$param) and $param["OrderDirection"] !== null) {
            $this->OrderDirection = $param["OrderDirection"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
