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
 * ModifyCosAuditMonitorAccount请求参数结构体
 *
 * @method string getResourceId() 获取<p>资源id</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源id</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method array getMonitorAppIdSet() 获取<p>需要监测的appid信息</p>
 * @method void setMonitorAppIdSet(array $MonitorAppIdSet) 设置<p>需要监测的appid信息</p>
 * @method array getBindBucket() 获取<p>选择存储桶映射关系</p>
 * @method void setBindBucket(array $BindBucket) 设置<p>选择存储桶映射关系</p>
 */
class ModifyCosAuditMonitorAccountRequest extends AbstractModel
{
    /**
     * @var string <p>资源id</p>
     */
    public $ResourceId;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @var array <p>需要监测的appid信息</p>
     */
    public $MonitorAppIdSet;

    /**
     * @var array <p>选择存储桶映射关系</p>
     */
    public $BindBucket;

    /**
     * @param string $ResourceId <p>资源id</p>
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param array $MonitorAppIdSet <p>需要监测的appid信息</p>
     * @param array $BindBucket <p>选择存储桶映射关系</p>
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
        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("MonitorAppIdSet",$param) and $param["MonitorAppIdSet"] !== null) {
            $this->MonitorAppIdSet = $param["MonitorAppIdSet"];
        }

        if (array_key_exists("BindBucket",$param) and $param["BindBucket"] !== null) {
            $this->BindBucket = [];
            foreach ($param["BindBucket"] as $key => $value){
                $obj = new CosBucketId();
                $obj->deserialize($value);
                array_push($this->BindBucket, $obj);
            }
        }
    }
}
