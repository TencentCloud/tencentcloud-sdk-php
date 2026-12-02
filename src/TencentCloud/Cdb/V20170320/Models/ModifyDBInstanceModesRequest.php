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
namespace TencentCloud\Cdb\V20170320\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyDBInstanceModes请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID，格式如：cdb-c1nl9rpv，与云数据库控制台页面中显示的实例ID相同。</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID，格式如：cdb-c1nl9rpv，与云数据库控制台页面中显示的实例ID相同。</p>
 * @method string getMode() 获取<p>云数据库的模式，目前仅支持传入 &quot;protectMode&quot; 表示修改主从同步方式。</p>
 * @method void setMode(string $Mode) 设置<p>云数据库的模式，目前仅支持传入 &quot;protectMode&quot; 表示修改主从同步方式。</p>
 * @method integer getProtectMode() 获取<p>数据同步方式，可选值：0-异步复制，1-半同步复制，2-强同步复制。</p>
 * @method void setProtectMode(integer $ProtectMode) 设置<p>数据同步方式，可选值：0-异步复制，1-半同步复制，2-强同步复制。</p>
 * @method boolean getSemiSyncAutoDegrade() 获取<p>支持半同步自定义降级</p>
 * @method void setSemiSyncAutoDegrade(boolean $SemiSyncAutoDegrade) 设置<p>支持半同步自定义降级</p>
 */
class ModifyDBInstanceModesRequest extends AbstractModel
{
    /**
     * @var string <p>实例ID，格式如：cdb-c1nl9rpv，与云数据库控制台页面中显示的实例ID相同。</p>
     */
    public $InstanceId;

    /**
     * @var string <p>云数据库的模式，目前仅支持传入 &quot;protectMode&quot; 表示修改主从同步方式。</p>
     */
    public $Mode;

    /**
     * @var integer <p>数据同步方式，可选值：0-异步复制，1-半同步复制，2-强同步复制。</p>
     */
    public $ProtectMode;

    /**
     * @var boolean <p>支持半同步自定义降级</p>
     */
    public $SemiSyncAutoDegrade;

    /**
     * @param string $InstanceId <p>实例ID，格式如：cdb-c1nl9rpv，与云数据库控制台页面中显示的实例ID相同。</p>
     * @param string $Mode <p>云数据库的模式，目前仅支持传入 &quot;protectMode&quot; 表示修改主从同步方式。</p>
     * @param integer $ProtectMode <p>数据同步方式，可选值：0-异步复制，1-半同步复制，2-强同步复制。</p>
     * @param boolean $SemiSyncAutoDegrade <p>支持半同步自定义降级</p>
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

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("ProtectMode",$param) and $param["ProtectMode"] !== null) {
            $this->ProtectMode = $param["ProtectMode"];
        }

        if (array_key_exists("SemiSyncAutoDegrade",$param) and $param["SemiSyncAutoDegrade"] !== null) {
            $this->SemiSyncAutoDegrade = $param["SemiSyncAutoDegrade"];
        }
    }
}
