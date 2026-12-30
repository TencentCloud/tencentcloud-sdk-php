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
 * ModifyFileBackupSource请求参数结构体
 *
 * @method string getBackupSourceId() 获取<p>备份源 ID（bs-xxx/cfs-xxx/ins-xxx）</p>
 * @method void setBackupSourceId(string $BackupSourceId) 设置<p>备份源 ID（bs-xxx/cfs-xxx/ins-xxx）</p>
 * @method string getBackupSourceName() 获取<p>备份源新名称，最长128个字符；与 FileStorageConfig 至少传入其一</p>
 * @method void setBackupSourceName(string $BackupSourceName) 设置<p>备份源新名称，最长128个字符；与 FileStorageConfig 至少传入其一</p>
 * @method FileStorageConfig getFileStorageConfig() 获取<p>新的云下 NAS 连接配置（结构体，覆盖式更新）；对 LOCAL_CFS_AGENT 与云上 CFS_AGENT 均生效</p>
 * @method void setFileStorageConfig(FileStorageConfig $FileStorageConfig) 设置<p>新的云下 NAS 连接配置（结构体，覆盖式更新）；对 LOCAL_CFS_AGENT 与云上 CFS_AGENT 均生效</p>
 */
class ModifyFileBackupSourceRequest extends AbstractModel
{
    /**
     * @var string <p>备份源 ID（bs-xxx/cfs-xxx/ins-xxx）</p>
     */
    public $BackupSourceId;

    /**
     * @var string <p>备份源新名称，最长128个字符；与 FileStorageConfig 至少传入其一</p>
     */
    public $BackupSourceName;

    /**
     * @var FileStorageConfig <p>新的云下 NAS 连接配置（结构体，覆盖式更新）；对 LOCAL_CFS_AGENT 与云上 CFS_AGENT 均生效</p>
     */
    public $FileStorageConfig;

    /**
     * @param string $BackupSourceId <p>备份源 ID（bs-xxx/cfs-xxx/ins-xxx）</p>
     * @param string $BackupSourceName <p>备份源新名称，最长128个字符；与 FileStorageConfig 至少传入其一</p>
     * @param FileStorageConfig $FileStorageConfig <p>新的云下 NAS 连接配置（结构体，覆盖式更新）；对 LOCAL_CFS_AGENT 与云上 CFS_AGENT 均生效</p>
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
        if (array_key_exists("BackupSourceId",$param) and $param["BackupSourceId"] !== null) {
            $this->BackupSourceId = $param["BackupSourceId"];
        }

        if (array_key_exists("BackupSourceName",$param) and $param["BackupSourceName"] !== null) {
            $this->BackupSourceName = $param["BackupSourceName"];
        }

        if (array_key_exists("FileStorageConfig",$param) and $param["FileStorageConfig"] !== null) {
            $this->FileStorageConfig = new FileStorageConfig();
            $this->FileStorageConfig->deserialize($param["FileStorageConfig"]);
        }
    }
}
