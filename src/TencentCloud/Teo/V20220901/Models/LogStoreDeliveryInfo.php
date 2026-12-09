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
 * 投递到 EdgeOne 日志库的配置信息，可通过 DescribeLogStores 接口查询可配置的日志库。
 *
 * @method string getZoneId() 获取<p>推送目标日志库所属站点 ID。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>推送目标日志库所属站点 ID。</p>
 * @method string getLogStoreId() 获取<p>推送目标日志库的 ID 。</p>
 * @method void setLogStoreId(string $LogStoreId) 设置<p>推送目标日志库的 ID 。</p>
 */
class LogStoreDeliveryInfo extends AbstractModel
{
    /**
     * @var string <p>推送目标日志库所属站点 ID。</p>
     */
    public $ZoneId;

    /**
     * @var string <p>推送目标日志库的 ID 。</p>
     */
    public $LogStoreId;

    /**
     * @param string $ZoneId <p>推送目标日志库所属站点 ID。</p>
     * @param string $LogStoreId <p>推送目标日志库的 ID 。</p>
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

        if (array_key_exists("LogStoreId",$param) and $param["LogStoreId"] !== null) {
            $this->LogStoreId = $param["LogStoreId"];
        }
    }
}
