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
 * DeleteDiskSecurityConfigurations请求参数结构体
 *
 * @method boolean getBindAutoSnapshotPolicy() 获取<p>是否删除BindAutoSnapshotPolicy项配置， 为true时，删除</p>
 * @method void setBindAutoSnapshotPolicy(boolean $BindAutoSnapshotPolicy) 设置<p>是否删除BindAutoSnapshotPolicy项配置， 为true时，删除</p>
 * @method boolean getBackupDeleteDisk() 获取<p>是否删除BackupDeleteDisk项配置， 为true时，删除</p>
 * @method void setBackupDeleteDisk(boolean $BackupDeleteDisk) 设置<p>是否删除BackupDeleteDisk项配置， 为true时，删除</p>
 * @method array getConfigurationTypes() 获取<p>需要额外关闭的配置类型列表。</p><p>枚举值：</p><ul><li>DEFAULT_ENCRYPTION： 关闭当前地域的默认加密配置</li></ul><p>不传或传空数组表示不关闭默认加密。包含 DEFAULT_ENCRYPTION 时不能同时传入 BindAutoSnapshotPolicy 或 BackupDeleteDisk，否则返回 InvalidParameter。</p>
 * @method void setConfigurationTypes(array $ConfigurationTypes) 设置<p>需要额外关闭的配置类型列表。</p><p>枚举值：</p><ul><li>DEFAULT_ENCRYPTION： 关闭当前地域的默认加密配置</li></ul><p>不传或传空数组表示不关闭默认加密。包含 DEFAULT_ENCRYPTION 时不能同时传入 BindAutoSnapshotPolicy 或 BackupDeleteDisk，否则返回 InvalidParameter。</p>
 */
class DeleteDiskSecurityConfigurationsRequest extends AbstractModel
{
    /**
     * @var boolean <p>是否删除BindAutoSnapshotPolicy项配置， 为true时，删除</p>
     */
    public $BindAutoSnapshotPolicy;

    /**
     * @var boolean <p>是否删除BackupDeleteDisk项配置， 为true时，删除</p>
     */
    public $BackupDeleteDisk;

    /**
     * @var array <p>需要额外关闭的配置类型列表。</p><p>枚举值：</p><ul><li>DEFAULT_ENCRYPTION： 关闭当前地域的默认加密配置</li></ul><p>不传或传空数组表示不关闭默认加密。包含 DEFAULT_ENCRYPTION 时不能同时传入 BindAutoSnapshotPolicy 或 BackupDeleteDisk，否则返回 InvalidParameter。</p>
     */
    public $ConfigurationTypes;

    /**
     * @param boolean $BindAutoSnapshotPolicy <p>是否删除BindAutoSnapshotPolicy项配置， 为true时，删除</p>
     * @param boolean $BackupDeleteDisk <p>是否删除BackupDeleteDisk项配置， 为true时，删除</p>
     * @param array $ConfigurationTypes <p>需要额外关闭的配置类型列表。</p><p>枚举值：</p><ul><li>DEFAULT_ENCRYPTION： 关闭当前地域的默认加密配置</li></ul><p>不传或传空数组表示不关闭默认加密。包含 DEFAULT_ENCRYPTION 时不能同时传入 BindAutoSnapshotPolicy 或 BackupDeleteDisk，否则返回 InvalidParameter。</p>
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

        if (array_key_exists("ConfigurationTypes",$param) and $param["ConfigurationTypes"] !== null) {
            $this->ConfigurationTypes = $param["ConfigurationTypes"];
        }
    }
}
