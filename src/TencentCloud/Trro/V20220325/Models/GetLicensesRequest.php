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
namespace TencentCloud\Trro\V20220325\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GetLicenses请求参数结构体
 *
 * @method integer getPageNum() 获取<p>页码</p>
 * @method void setPageNum(integer $PageNum) 设置<p>页码</p>
 * @method integer getPageSize() 获取<p>页面数量</p>
 * @method void setPageSize(integer $PageSize) 设置<p>页面数量</p>
 * @method string getProjectId() 获取<p>项目id</p>
 * @method void setProjectId(string $ProjectId) 设置<p>项目id</p>
 * @method string getDeviceId() 获取<p>设备id</p>
 * @method void setDeviceId(string $DeviceId) 设置<p>设备id</p>
 * @method integer getStatus() 获取<p>license状态：0:未绑定；1:已绑定；2:已停服；3:已退费</p>
 * @method void setStatus(integer $Status) 设置<p>license状态：0:未绑定；1:已绑定；2:已停服；3:已退费</p>
 */
class GetLicensesRequest extends AbstractModel
{
    /**
     * @var integer <p>页码</p>
     */
    public $PageNum;

    /**
     * @var integer <p>页面数量</p>
     */
    public $PageSize;

    /**
     * @var string <p>项目id</p>
     */
    public $ProjectId;

    /**
     * @var string <p>设备id</p>
     */
    public $DeviceId;

    /**
     * @var integer <p>license状态：0:未绑定；1:已绑定；2:已停服；3:已退费</p>
     */
    public $Status;

    /**
     * @param integer $PageNum <p>页码</p>
     * @param integer $PageSize <p>页面数量</p>
     * @param string $ProjectId <p>项目id</p>
     * @param string $DeviceId <p>设备id</p>
     * @param integer $Status <p>license状态：0:未绑定；1:已绑定；2:已停服；3:已退费</p>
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
        if (array_key_exists("PageNum",$param) and $param["PageNum"] !== null) {
            $this->PageNum = $param["PageNum"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("DeviceId",$param) and $param["DeviceId"] !== null) {
            $this->DeviceId = $param["DeviceId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
