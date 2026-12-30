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
namespace TencentCloud\Bdrc\V20260330\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 云下NAS存储备份连接配置
 *
 * @method string getMountCommand() 获取<p>挂载云下 NAS 的自定义命令（敏感信息，加密存储；LOCAL_CFS_AGENT 的资源定位键）</p>
 * @method void setMountCommand(string $MountCommand) 设置<p>挂载云下 NAS 的自定义命令（敏感信息，加密存储；LOCAL_CFS_AGENT 的资源定位键）</p>
 */
class FileStorageConfig extends AbstractModel
{
    /**
     * @var string <p>挂载云下 NAS 的自定义命令（敏感信息，加密存储；LOCAL_CFS_AGENT 的资源定位键）</p>
     */
    public $MountCommand;

    /**
     * @param string $MountCommand <p>挂载云下 NAS 的自定义命令（敏感信息，加密存储；LOCAL_CFS_AGENT 的资源定位键）</p>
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
        if (array_key_exists("MountCommand",$param) and $param["MountCommand"] !== null) {
            $this->MountCommand = $param["MountCommand"];
        }
    }
}
