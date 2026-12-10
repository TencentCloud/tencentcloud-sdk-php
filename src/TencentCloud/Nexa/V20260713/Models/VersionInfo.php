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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * <p>VersionInfo 版本信息</p>
 *
 * @method string getVersion() 获取<p>内核版本号，可直接作为创建实例的 KernelVersion 参数传入</p>
 * @method void setVersion(string $Version) 设置<p>内核版本号，可直接作为创建实例的 KernelVersion 参数传入</p>
 * @method string getTag() 获取<p>版本标签。取值：stable-稳定版，beta-测试版</p>
 * @method void setTag(string $Tag) 设置<p>版本标签。取值：stable-稳定版，beta-测试版</p>
 * @method string getReleaseTime() 获取<p>版本发布时间，格式 YYYY-MM-DD HH:mm:ss；未记录时为空字符串</p>
 * @method void setReleaseTime(string $ReleaseTime) 设置<p>版本发布时间，格式 YYYY-MM-DD HH:mm:ss；未记录时为空字符串</p>
 */
class VersionInfo extends AbstractModel
{
    /**
     * @var string <p>内核版本号，可直接作为创建实例的 KernelVersion 参数传入</p>
     */
    public $Version;

    /**
     * @var string <p>版本标签。取值：stable-稳定版，beta-测试版</p>
     */
    public $Tag;

    /**
     * @var string <p>版本发布时间，格式 YYYY-MM-DD HH:mm:ss；未记录时为空字符串</p>
     */
    public $ReleaseTime;

    /**
     * @param string $Version <p>内核版本号，可直接作为创建实例的 KernelVersion 参数传入</p>
     * @param string $Tag <p>版本标签。取值：stable-稳定版，beta-测试版</p>
     * @param string $ReleaseTime <p>版本发布时间，格式 YYYY-MM-DD HH:mm:ss；未记录时为空字符串</p>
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
        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("Tag",$param) and $param["Tag"] !== null) {
            $this->Tag = $param["Tag"];
        }

        if (array_key_exists("ReleaseTime",$param) and $param["ReleaseTime"] !== null) {
            $this->ReleaseTime = $param["ReleaseTime"];
        }
    }
}
