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
 * DescribeLogAnalysisAccessAutoSyncConfig返回参数结构体
 *
 * @method boolean getEnabled() 获取<p>自动同步开关。true：开启；false：关闭</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>自动同步开关。true：开启；false：关闭</p>
 * @method integer getSourceAppId() 获取<p>作为配置模板的源账号 AppId</p>
 * @method void setSourceAppId(integer $SourceAppId) 设置<p>作为配置模板的源账号 AppId</p>
 * @method string getAccountScope() 获取<p>自动同步目标账号范围。ALL：全部集团成员账号；SPECIFIED：指定成员 + 新纳管账号自动纳入</p>
 * @method void setAccountScope(string $AccountScope) 设置<p>自动同步目标账号范围。ALL：全部集团成员账号；SPECIFIED：指定成员 + 新纳管账号自动纳入</p>
 * @method integer getSyncMode() 获取<p>同步模式。1：仅同步未配置的账号；2：全部覆盖</p>
 * @method void setSyncMode(integer $SyncMode) 设置<p>同步模式。1：仅同步未配置的账号；2：全部覆盖</p>
 * @method boolean getSyncStorageLanguage() 获取<p>是否同步存储语言配置</p>
 * @method void setSyncStorageLanguage(boolean $SyncStorageLanguage) 设置<p>是否同步存储语言配置</p>
 * @method array getTargetAppIds() 获取<p>显式指定的目标成员 AppId 列表（AccountScope=ALL 时可为空）</p>
 * @method void setTargetAppIds(array $TargetAppIds) 设置<p>显式指定的目标成员 AppId 列表（AccountScope=ALL 时可为空）</p>
 * @method string getUpdateTime() 获取<p>策略最近更新时间</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>策略最近更新时间</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeLogAnalysisAccessAutoSyncConfigResponse extends AbstractModel
{
    /**
     * @var boolean <p>自动同步开关。true：开启；false：关闭</p>
     */
    public $Enabled;

    /**
     * @var integer <p>作为配置模板的源账号 AppId</p>
     */
    public $SourceAppId;

    /**
     * @var string <p>自动同步目标账号范围。ALL：全部集团成员账号；SPECIFIED：指定成员 + 新纳管账号自动纳入</p>
     */
    public $AccountScope;

    /**
     * @var integer <p>同步模式。1：仅同步未配置的账号；2：全部覆盖</p>
     */
    public $SyncMode;

    /**
     * @var boolean <p>是否同步存储语言配置</p>
     */
    public $SyncStorageLanguage;

    /**
     * @var array <p>显式指定的目标成员 AppId 列表（AccountScope=ALL 时可为空）</p>
     */
    public $TargetAppIds;

    /**
     * @var string <p>策略最近更新时间</p>
     */
    public $UpdateTime;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param boolean $Enabled <p>自动同步开关。true：开启；false：关闭</p>
     * @param integer $SourceAppId <p>作为配置模板的源账号 AppId</p>
     * @param string $AccountScope <p>自动同步目标账号范围。ALL：全部集团成员账号；SPECIFIED：指定成员 + 新纳管账号自动纳入</p>
     * @param integer $SyncMode <p>同步模式。1：仅同步未配置的账号；2：全部覆盖</p>
     * @param boolean $SyncStorageLanguage <p>是否同步存储语言配置</p>
     * @param array $TargetAppIds <p>显式指定的目标成员 AppId 列表（AccountScope=ALL 时可为空）</p>
     * @param string $UpdateTime <p>策略最近更新时间</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("SourceAppId",$param) and $param["SourceAppId"] !== null) {
            $this->SourceAppId = $param["SourceAppId"];
        }

        if (array_key_exists("AccountScope",$param) and $param["AccountScope"] !== null) {
            $this->AccountScope = $param["AccountScope"];
        }

        if (array_key_exists("SyncMode",$param) and $param["SyncMode"] !== null) {
            $this->SyncMode = $param["SyncMode"];
        }

        if (array_key_exists("SyncStorageLanguage",$param) and $param["SyncStorageLanguage"] !== null) {
            $this->SyncStorageLanguage = $param["SyncStorageLanguage"];
        }

        if (array_key_exists("TargetAppIds",$param) and $param["TargetAppIds"] !== null) {
            $this->TargetAppIds = $param["TargetAppIds"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
