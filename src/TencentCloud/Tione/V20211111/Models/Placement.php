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
 * 可用区信息
 *
 * @method string getZone() 获取<p>地域</p>
 * @method void setZone(string $Zone) 设置<p>地域</p>
 * @method string getProjectIdSet() 获取<p>项目Id</p>
 * @method void setProjectIdSet(string $ProjectIdSet) 设置<p>项目Id</p>
 * @method array getHostIds() 获取<p>主机Id</p>
 * @method void setHostIds(array $HostIds) 设置<p>主机Id</p>
 * @method string getHostIp() 获取<p>主机ip</p>
 * @method void setHostIp(string $HostIp) 设置<p>主机ip</p>
 * @method string getProjectId() 获取<p>项目Id</p>
 * @method void setProjectId(string $ProjectId) 设置<p>项目Id</p>
 */
class Placement extends AbstractModel
{
    /**
     * @var string <p>地域</p>
     */
    public $Zone;

    /**
     * @var string <p>项目Id</p>
     */
    public $ProjectIdSet;

    /**
     * @var array <p>主机Id</p>
     */
    public $HostIds;

    /**
     * @var string <p>主机ip</p>
     */
    public $HostIp;

    /**
     * @var string <p>项目Id</p>
     */
    public $ProjectId;

    /**
     * @param string $Zone <p>地域</p>
     * @param string $ProjectIdSet <p>项目Id</p>
     * @param array $HostIds <p>主机Id</p>
     * @param string $HostIp <p>主机ip</p>
     * @param string $ProjectId <p>项目Id</p>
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
        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("ProjectIdSet",$param) and $param["ProjectIdSet"] !== null) {
            $this->ProjectIdSet = $param["ProjectIdSet"];
        }

        if (array_key_exists("HostIds",$param) and $param["HostIds"] !== null) {
            $this->HostIds = $param["HostIds"];
        }

        if (array_key_exists("HostIp",$param) and $param["HostIp"] !== null) {
            $this->HostIp = $param["HostIp"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }
    }
}
