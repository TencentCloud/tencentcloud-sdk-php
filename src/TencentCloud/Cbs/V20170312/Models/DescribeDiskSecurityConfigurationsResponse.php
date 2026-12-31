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
namespace TencentCloud\Cbs\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeDiskSecurityConfigurations返回参数结构体
 *
 * @method array getBindAutoSnapshotPolicy() 获取<p>默认绑定定期快照策略的可用区集合</p>
 * @method void setBindAutoSnapshotPolicy(array $BindAutoSnapshotPolicy) 设置<p>默认绑定定期快照策略的可用区集合</p>
 * @method array getBackupDeleteDisk() 获取<p>默认执行被动销毁时快照备份的可用区集合</p>
 * @method void setBackupDeleteDisk(array $BackupDeleteDisk) 设置<p>默认执行被动销毁时快照备份的可用区集合</p>
 * @method DefaultEncryption getDefaultEncryption() 获取<p>当前请求地域的默认加密配置。ConfigurationTypes 包含 DEFAULT_ENCRYPTION、主账号命中白名单且成功读取地域配置时返回。未请求该配置、主账号未命中白名单或读取地域配置失败时，响应省略此字段，两个原有配置列表照常返回。只有明确返回 State=DISABLED 才表示本地域已关闭默认加密。已关闭时的返回示例：{&quot;State&quot;:&quot;DISABLED&quot;,&quot;KmsKeyId&quot;:&quot;&quot;}。</p>
 * @method void setDefaultEncryption(DefaultEncryption $DefaultEncryption) 设置<p>当前请求地域的默认加密配置。ConfigurationTypes 包含 DEFAULT_ENCRYPTION、主账号命中白名单且成功读取地域配置时返回。未请求该配置、主账号未命中白名单或读取地域配置失败时，响应省略此字段，两个原有配置列表照常返回。只有明确返回 State=DISABLED 才表示本地域已关闭默认加密。已关闭时的返回示例：{&quot;State&quot;:&quot;DISABLED&quot;,&quot;KmsKeyId&quot;:&quot;&quot;}。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeDiskSecurityConfigurationsResponse extends AbstractModel
{
    /**
     * @var array <p>默认绑定定期快照策略的可用区集合</p>
     */
    public $BindAutoSnapshotPolicy;

    /**
     * @var array <p>默认执行被动销毁时快照备份的可用区集合</p>
     */
    public $BackupDeleteDisk;

    /**
     * @var DefaultEncryption <p>当前请求地域的默认加密配置。ConfigurationTypes 包含 DEFAULT_ENCRYPTION、主账号命中白名单且成功读取地域配置时返回。未请求该配置、主账号未命中白名单或读取地域配置失败时，响应省略此字段，两个原有配置列表照常返回。只有明确返回 State=DISABLED 才表示本地域已关闭默认加密。已关闭时的返回示例：{&quot;State&quot;:&quot;DISABLED&quot;,&quot;KmsKeyId&quot;:&quot;&quot;}。</p>
     */
    public $DefaultEncryption;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $BindAutoSnapshotPolicy <p>默认绑定定期快照策略的可用区集合</p>
     * @param array $BackupDeleteDisk <p>默认执行被动销毁时快照备份的可用区集合</p>
     * @param DefaultEncryption $DefaultEncryption <p>当前请求地域的默认加密配置。ConfigurationTypes 包含 DEFAULT_ENCRYPTION、主账号命中白名单且成功读取地域配置时返回。未请求该配置、主账号未命中白名单或读取地域配置失败时，响应省略此字段，两个原有配置列表照常返回。只有明确返回 State=DISABLED 才表示本地域已关闭默认加密。已关闭时的返回示例：{&quot;State&quot;:&quot;DISABLED&quot;,&quot;KmsKeyId&quot;:&quot;&quot;}。</p>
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
        if (array_key_exists("BindAutoSnapshotPolicy",$param) and $param["BindAutoSnapshotPolicy"] !== null) {
            $this->BindAutoSnapshotPolicy = $param["BindAutoSnapshotPolicy"];
        }

        if (array_key_exists("BackupDeleteDisk",$param) and $param["BackupDeleteDisk"] !== null) {
            $this->BackupDeleteDisk = $param["BackupDeleteDisk"];
        }

        if (array_key_exists("DefaultEncryption",$param) and $param["DefaultEncryption"] !== null) {
            $this->DefaultEncryption = new DefaultEncryption();
            $this->DefaultEncryption->deserialize($param["DefaultEncryption"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
