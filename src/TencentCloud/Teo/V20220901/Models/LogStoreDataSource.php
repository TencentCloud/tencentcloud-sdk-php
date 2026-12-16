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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 日志库内日志来源，当前支持的日志来源为实时日志投递任务。
可通过 [DescribeRealtimeLogDeliveryTasks](https://cloud.tencent.com/document/product/1552/104110) 接口查询对应实时日志投递任务详情。
 *
 * @method string getZoneId() 获取<p>实时日志投递任务归属站点 ID 。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>实时日志投递任务归属站点 ID 。</p>
 * @method string getRealtimeLogDeliveryTaskId() 获取<p>写入本日志库的实时日志投递任务 ID 。</p>
 * @method void setRealtimeLogDeliveryTaskId(string $RealtimeLogDeliveryTaskId) 设置<p>写入本日志库的实时日志投递任务 ID 。</p>
 */
class LogStoreDataSource extends AbstractModel
{
    /**
     * @var string <p>实时日志投递任务归属站点 ID 。</p>
     */
    public $ZoneId;

    /**
     * @var string <p>写入本日志库的实时日志投递任务 ID 。</p>
     */
    public $RealtimeLogDeliveryTaskId;

    /**
     * @param string $ZoneId <p>实时日志投递任务归属站点 ID 。</p>
     * @param string $RealtimeLogDeliveryTaskId <p>写入本日志库的实时日志投递任务 ID 。</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("RealtimeLogDeliveryTaskId",$param) and $param["RealtimeLogDeliveryTaskId"] !== null) {
            $this->RealtimeLogDeliveryTaskId = $param["RealtimeLogDeliveryTaskId"];
        }
    }
}
