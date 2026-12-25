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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyCosAuditBucketMonitorStatus请求参数结构体
 *
 * @method array getBucketNameSet() 获取<p>存储桶集合</p>
 * @method void setBucketNameSet(array $BucketNameSet) 设置<p>存储桶集合</p>
 * @method integer getMonitorStatus() 获取<p>0 关闭 1 开启</p>
 * @method void setMonitorStatus(integer $MonitorStatus) 设置<p>0 关闭 1 开启</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 */
class ModifyCosAuditBucketMonitorStatusRequest extends AbstractModel
{
    /**
     * @var array <p>存储桶集合</p>
     */
    public $BucketNameSet;

    /**
     * @var integer <p>0 关闭 1 开启</p>
     */
    public $MonitorStatus;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @param array $BucketNameSet <p>存储桶集合</p>
     * @param integer $MonitorStatus <p>0 关闭 1 开启</p>
     * @param array $MemberId <p>集团账号的成员id</p>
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
        if (array_key_exists("BucketNameSet",$param) and $param["BucketNameSet"] !== null) {
            $this->BucketNameSet = $param["BucketNameSet"];
        }

        if (array_key_exists("MonitorStatus",$param) and $param["MonitorStatus"] !== null) {
            $this->MonitorStatus = $param["MonitorStatus"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
